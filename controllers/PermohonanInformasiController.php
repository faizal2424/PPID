<?php

namespace app\controllers;

use Yii;
use app\models\PermohonanInformasi;
use app\models\search\PermohonanInformasi as PermohonanInformasiSearch;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\Response;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use yii\web\UploadedFile;
use app\models\JawabanPermohonan;
use app\components\PpidHelper;
use app\components\EmailService;
use yii\helpers\Url;
/**
 * PermohonanInformasiController implements the CRUD actions for PermohonanInformasi model.
 */
class PermohonanInformasiController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete','preview-file','jawaban','delete-lampiran','pilih-jawaban-opd','lengkapi'],
                'rules' => [
                    // Akses umum (selain delete): hanya yang punya permission 'manajemen-dok-ip'
                    [
                        'actions' => ['index', 'view', 'create', 'update','jawaban','delete-lampiran','pilih-jawaban-opd'],
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('manajemen-permohonan');
                        },
                    ],
                    // Akses delete: hanya superadmin dan ppid-utama
                    [
                        'actions' => ['delete'],
                        'allow' => true,
                        'roles' => ['admin', 'ppid-utama'],
                    ],
                    [
                        'actions' => ['lengkapi', 'preview-file'],
                        'allow' => true,
                        'roles' => ['@', '?'], // @ untuk user login, ? untuk tamu
                    ],
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                     'delete-lampiran' => ['POST', 'DELETE'],
                ],
            ],
        ];
    }

    public function actionLengkapi($code)
    {
        $this->layout = 'guest'; // Gunakan layout ringan khusus publik

        $model = PermohonanInformasi::find()->where(['pemohon_token' => $code])->one();
        
        if (!$model) {
            throw new NotFoundHttpException('Kode akses tidak valid atau halaman kadaluarsa.');
        }
        if ($model->checklist_ktp === 'Y' && $model->checklist_formulir === 'Y') {
            throw new NotFoundHttpException('Kode akses tidak valid atau halaman kadaluarsa.');
        }
        
        $oldKtp = $model->ktp_pribadi;

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            $model->scenario = 'update-dokumen'; // gunakan skenario validasi jika perlu
             // KTP Pribadi
            $model->ktp_pribadi = PpidHelper::handleFileUpload($model, 'ktp_pribadi', $oldKtp);
            
            if ($model->validate() && $model->save(false)) {
                $model->addTracer('Diproses', 'Kelengkapan sudah diperbarui. Menunggu validasi petugas.', Yii::$app->params['staff-default']);
                Yii::$app->session->setFlash('kelengkapanTersimpan', true);
                $model->respon_status = 1;
                $model->respon_pemohon = 'Kelengkapan sudah diperbahui. Mohon dicek Ulang';
                if ($model->save(false)) {
                    return $this->refresh();
                }// tetap di halaman agar bisa tampil alert
            }
            
        }

        return $this->render('_lengkapi-dokumen', [
            'model' => $model,
        ]);
    }


    private function pilihJawabanOpd($uuid)
    {
        $permohonan = $this->findModel($uuid);
        if (!$permohonan || !PpidHelper::isPpidStaff()) {
            throw new ForbiddenHttpException('Tidak diizinkan.');
        }

        $selectedIds = Yii::$app->request->post('selected_opd_ids', []);

        
        // Reset semua ke 0, termasuk is_verified dan verified_by
        JawabanPermohonan::updateAll(
            [
                'is_selected_by_ppid_staff' => 0,
                'is_verified' => 0,
                'verified_by' => null,
            ],
            ['permohonan_id' => $permohonan->id]
        );


        // Set yang dipilih ke 1
        if (!empty($selectedIds)) {
            JawabanPermohonan::updateAll(
                ['is_selected_by_ppid_staff' => 1, 'is_verified' => 1, 'verified_by' => Yii::$app->user->id],
                [
                    'permohonan_id' => $permohonan->id,
                    'opd_id' => $selectedIds,
                ]
            );
        }

        Yii::$app->session->setFlash('success', 'Jawaban OPD yang disetujui berhasil diperbarui.');
        return $this->redirect(['update', 'uuid' => $uuid]);
    }


  public function actionJawaban($uuid)
    {
        $permohonan = $this->findModel($uuid);
        if (!$permohonan) {
            throw new NotFoundHttpException('Data permohonan tidak ditemukan.');
        }

        $requestedOpdId = Yii::$app->request->get('opd');
        $currentUser = Yii::$app->user;
        $currentOpdId = null;

        // Tentukan OPD ID berdasarkan role:
        if (PpidHelper::isPpidDinas()) {
            // Jika PPID Dinas, hanya izinkan opd_id miliknya sendiri
            $currentOpdId = $currentUser->identity->profile->opd_id;
        } elseif (PpidHelper::isPpidStaff() || PpidHelper::isPpidUtama()) {
            // PPID Staff/Utama bisa akses berdasarkan parameter "opd"
            $currentOpdId = $requestedOpdId;
        }

        if (!$currentOpdId) {
            throw new BadRequestHttpException('ID OPD tidak valid atau tidak tersedia.');
        }

        $model = JawabanPermohonan::findOne([
            'permohonan_id' => $permohonan->id,
            'opd_id' => $currentOpdId,
        ]);

        if ($model === null) {
            $model = new JawabanPermohonan();
            $model->permohonan_id = $permohonan->id;
            $model->opd_id = $currentOpdId;
        }

        // Ambil lampiran lama
        $existing = [];
        if (!$model->isNewRecord && !empty($model->lampiran)) {
            $existing = is_string($model->lampiran) ? json_decode($model->lampiran, true) : $model->lampiran;
        }

        // === HANDLE POST ===
        if ($this->request->isPost) {
            $post = Yii::$app->request->post();
            $model->load($post);

            // Upload multiple file
            $files = UploadedFile::getInstancesByName('JawabanPermohonan[lampiran]');
            $newFiles = [];
            foreach ($files as $file) {
                $baseName = str_replace(' ', '_', $file->baseName);
                $filename = time() . '_' . $baseName . '.' . $file->extension;
                $path = Yii::getAlias('@webroot/uploads/jawaban/') . $filename;
                if ($file->saveAs($path)) {
                    $newFiles[] = $filename;
                }
            }

            // Gabung file lama + baru
            $model->lampiran = json_encode(array_merge($existing, $newFiles));

            // Set nilai tambahan
            $model->revisi_jawaban = $post['JawabanPermohonan']['revisi_jawaban'] ?? null;
            $model->catatan = $post['JawabanPermohonan']['catatan'] ?? null;

            if ($model->isNewRecord) {
                $model->created_by = $currentUser->id;
            }

            if(PpidHelper::isPpidStaff() && $post['JawabanPermohonan']['status'] == 'Disetujui') {
                $model->is_selected_by_ppid_staff = 1;
            } else {
                $model->is_selected_by_ppid_staff = 0;
            }

            if ($model->save(false)) {
                // Cek status jika disubmit
                if (isset($post['JawabanPermohonan']['status'])) {
                    $statusJawaban = $post['JawabanPermohonan']['status'];
                    if ($statusJawaban == 'Revisi') {
                        $permohonan->addTracer('Diproses', 'Menunggu Revisi dari PIC PPID Dinas', $currentUser->id);
                        $model->addHistory($model->draft_jawaban, $model->revisi_jawaban, $model->catatan, $currentUser->id);
                    } else {
                        $permohonan->status_verifikasi = 'Diproses';
                        if ($permohonan->save(false)) {
                            $permohonan->addTracer('Diproses', 'Draf jawaban disetujui oleh PPID Utama', $currentUser->id);
                        }
                        return $this->redirect(['update', 'uuid' => $permohonan->uuid]);
                    }
                } else {
                    $permohonan->addTracer('Diproses', 'Verifikasi oleh PIC Utama', $currentUser->id);
                }

                Yii::$app->session->setFlash('success', 'Jawaban permohonan berhasil disimpan.');
                return $this->redirect(['update', 'uuid' => $permohonan->uuid]);
            }
        }

        return $this->render('_verifikasi', [
            'model' => $model,
            'permohonan' => $permohonan,
        ]);
    }



    public function actionDeleteLampiran($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        // ambil nama file dari parameter POST 'key'
        $file = Yii::$app->request->post('key');

        if (!$file) {
            return ['error' => 'Parameter file tidak diterima.'];
        }

        // decode spasi dll. jika perlu
        $file = urldecode($file);

        $model = JawabanPermohonan::findOne($id);
        if (!$model || empty($model->lampiran)) {
            return ['error' => 'Data tidak ditemukan atau lampiran kosong.'];
        }

        // pastikan $model->lampiran berbentuk array
        $lampiran = is_string($model->lampiran)
            ? json_decode($model->lampiran, true)
            : $model->lampiran;

        $key = array_search($file, $lampiran);
        if ($key === false) {
            return ['error' => 'Lampiran tidak ditemukan.'];
        }

        // hapus dari array & file fisik
        unset($lampiran[$key]);
        $lampiran = array_values($lampiran);

        $path = Yii::getAlias('@webroot/uploads/jawaban/') . $file;
        if (file_exists($path)) {
            @unlink($path);
        }

        $model->lampiran = json_encode($lampiran);
        $model->save(false);

        return ['success' => true];
    }

    /**
     * Lists all PermohonanInformasi models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PermohonanInformasiSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PermohonanInformasi model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($uuid)
    {
        return $this->render('view', [
            'model' => $this->findModel($uuid),
        ]);
    }

    /**
     * Creates a new PermohonanInformasi model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new PermohonanInformasi();

        if ($this->request->isPost) {
                $model->load($this->request->post());
                $post = $this->request->post();
                // handle file upload
                $uploadFields = [
                    'ktp_pribadi' => true, // selalu diupload
                    'akta_notaris' => $model->kategori_permintaan === 'Lembaga / Organisasi',
                    'surat_kuasa' => $model->kategori_permintaan === 'Kelompok Orang',
                ];

                foreach ($uploadFields as $field => $condition) {
                    if ($condition) {
                        $uploadedFile = UploadedFile::getInstance($model, $field);
                        if ($uploadedFile) {
                            $model->$field = file_get_contents($uploadedFile->tempName);
                        }
                    }
                }
                // set property lainnya
                $model->metode = 'Offline'; //karen langsung dari admin panel
                $model->created_by = Yii::$app->user->id;
                $model->jenis_kelamin = ($post['PermohonanInformasi']['jenis_kelamin'] == '' ? 'Other' : $post['PermohonanInformasi']['jenis_kelamin']);
                if (PpidHelper::isPpidDinas()) {
                    $model->opd_id = json_encode([(string) Yii::$app->user->identity->profile->opd_id]);
                }

            if ($model->save(false)) { // skip validation jika perlu, atau gunakan $model->save()
                Yii::$app->session->setFlash('success', 'Permohonan berhasil ditambahkan.');
                // add tracer log
                $model->addTracer('Menunggu', 'Permohonan Telah diinput petugas. Menunggu proses verifikasi kelengkapan dokumen', Yii::$app->user->id);

                // return $this->redirect(Yii::$app->request->referrer);
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing PermohonanInformasi model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($uuid)
    {
        $model = $this->findModel($uuid,true);

        if (!$model) {
            throw new NotFoundHttpException("Permohonan tidak ditemukan.");
        }

        if ($this->request->isPost) {
            $post = Yii::$app->request->post();
            // echo "<pre>";
            // print_r($post);
            // exit();
            $now = date('Y-m-d H:i:s');
            $userId = Yii::$app->user->id;

            $oldKtp = $model->ktp_pribadi; // simpan KTP sebelumnya
            $oldAkta = $model->akta_notaris; 
            $oldKuasa = $model->surat_kuasa; 
            $oldJK = $model->jenis_kelamin; 

            $model->load($this->request->post());
            // KTP Pribadi
            $model->ktp_pribadi = PpidHelper::handleFileUpload($model, 'ktp_pribadi', $oldKtp);

            // Akta Notaris
            $model->akta_notaris = PpidHelper::handleFileUpload($model, 'akta_notaris', $oldAkta);
            
            $model->surat_kuasa = PpidHelper::handleFileUpload($model, 'surat_kuasa', $oldKuasa);

            if(PpidHelper::isPpidDinas() || PpidHelper::isPpidStaff()){
                $model->checklist_formulir = Yii::$app->request->post('checklist_formulir');
                $model->checklist_ktp = Yii::$app->request->post('checklist_ktp');
                $model->catatan_pemohon = Yii::$app->request->post('catatan_pemohon');
            }
            
            $jkInput = $post['PermohonanInformasi']['jenis_kelamin'] ?? '';
            $model->jenis_kelamin = ($jkInput === '' ? $oldJK : $jkInput);

            
             if(Yii::$app->request->post('dokumen-lengkap') == 1) {
                $model->addTracer('Diproses', 'Verifikasi kelengkapan dokumen oleh Petugas', Yii::$app->user->id);
             }
             
            if(Yii::$app->request->post('perbaikan-dokumen') == 1) {
                $nama = $model->nama_lengkap ?: ($model->nama_lembaga ?: $model->nama_kelompok);
                EmailService::send(
                    $model->email,
                    'Perbaikan Dokumen Permohonan Anda ('. $model->kode_permohonan .')',
                    'kelengkapan-tidak-lengkap',
                    [
                        'namaPemohon'   => $nama,
                        'kodePermohonan'=> $model->kode_permohonan,
                        'tautanUpdate'  => Url::to(['/permohonan-informasi/lengkapi', 'code' => $model->pemohon_token], true),
                        'alasan'        => $model->catatan_pemohon, // atau kolom catatan dari validator
                        'butuhKtp'      => $model->checklist_ktp === 'N',
                        'butuhFormulir' => $model->checklist_formulir === 'N',
                    ]
                );
                $model->addTracer('Menunggu', 'Menunggu proses perbaikan kelengkapan dokumen oleh pemohon. '. $model->catatan_pemohon, Yii::$app->user->id);
            }

            if(Yii::$app->request->post('selected-jawaban') == 1) {
                $model->addTracer('Diproses', 'Jawaban sudah di verifikasi Petugas', Yii::$app->user->id);
                $this->pilihJawabanOpd($model->uuid);
             }

             if (Yii::$app->request->post('finalisasi-jawaban') == 1) {
                $model->addTracer(
                    'Disetujui',
                    'Permohonan Informasi telah selesai dan jawaban dikirim melalui Email / Whatsapp',
                    $userId
                );
            
                $model->tanggal_selesai = $now;
                $model->status_verifikasi = 'Disetujui';
            
                $jawabanList = JawabanPermohonan::find()
                    ->where(['permohonan_id' => $model->id, 'hasil_jawaban' => 'Disetujui'])
                    ->all();
            
                foreach ($jawabanList as $jawaban) {
                    $jawaban->finalized_by = $userId;
                    $jawaban->save(false); // false = skip validation
                }
            }
            

           if (isset($post['PermohonanInformasi']['status_verifikasi'])) {
                $status = $post['PermohonanInformasi']['status_verifikasi'];
                
                $model->verified_at = $now;
                $model->verified_by = $userId;

                if ($status === 'Disetujui') {
                    $model->tanggal_selesai = $now;
                    $jawabanList = JawabanPermohonan::find()
                    ->where(['permohonan_id' => $model->id, 'hasil_jawaban' => 'Disetujui'])
                    ->all();
            
                    foreach ($jawabanList as $jawaban) {
                        $jawaban->finalized_by = $userId;
                        $jawaban->save(false); // false = skip validation
                    }
                    $model->addTracer('Disetujui', 'Permohonan Informasi telah selesai dan jawaban dikirim melalui Email / Whatsapp', $userId);
                } elseif ($status === 'Ditolak') {
                    $model->addTracer('Ditolak', 'Permohonan Informasi ditolak dan jawaban dikirim melalui Email / Whatsapp', $userId);
                } else {
                    $model->addTracer('Diproses', 'Permohonan Informasi sedang diproses oleh Petugas', $userId);
                }
            }

            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Permohonan berhasil diperbarui.');
                return $this->redirect(Yii::$app->request->referrer);

                // return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }


    /**
     * Deletes an existing PermohonanInformasi model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($uuid)
    {
        if (!Yii::$app->user->can('admin') && !Yii::$app->user->can('ppid-utama')) {
            throw new ForbiddenHttpException('Anda tidak memiliki izin untuk menghapus data.');
        }
    
        $this->findModel($uuid)->delete();
        Yii::$app->session->setFlash('delete', 'Data berhasil dihapus.');
        return $this->redirect(Yii::$app->request->referrer);
    }

    /**
     * Finds the PermohonanInformasi model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return PermohonanInformasi the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(string $uuid, bool $withTracers = false)
    {
        $query = PermohonanInformasi::find()->where(['uuid' => $uuid]);

        if ($withTracers) {
            $query->with(['tracers']);     // eager-load hanya bila diperlukan
        }

        if (($model = $query->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
   public function actionPreviewFile($uuid, $jenis)
    {
        $model = $this->findModel($uuid);

        // Pastikan nama atribut valid
        $allowedFields = ['ktp_pribadi', 'akta_notaris', 'surat_kuasa'];
        if (!in_array($jenis, $allowedFields)) {
            throw new \yii\web\BadRequestHttpException('Jenis file tidak dikenal.');
        }

        $data = $model->{$jenis};

        if ($data) {
            // Deteksi MIME type
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->buffer($data);

            // Manual fallback
            if (strncmp($data, '%PDF', 4) === 0) {
                $mimeType = 'application/pdf';
            } elseif (substr($data, 0, 4) === "\x89PNG") {
                $mimeType = 'image/png';
            } elseif (substr($data, 0, 2) === "\xFF\xD8") {
                $mimeType = 'image/jpeg';
            } elseif (substr($data, 0, 2) === "BM") {
                $mimeType = 'image/bmp';
            }

            Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
            Yii::$app->response->headers->add('Content-Type', $mimeType);
            Yii::$app->response->headers->add('Content-Disposition', 'inline; filename="'.$jenis.'.' . explode('/', $mimeType)[1] . '"');

            return $data;
        }

        throw new \yii\web\NotFoundHttpException('File tidak ditemukan.');
    }


    

}
