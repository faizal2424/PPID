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
use yii\web\UploadedFile;
use app\models\JawabanPermohonan;
use app\components\PpidHelper;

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
                'only' => ['index', 'view', 'create', 'update', 'delete','preview-file','jawaban','delete-lampiran'],
                'rules' => [
                    // Akses umum (selain delete): hanya yang punya permission 'manajemen-dok-ip'
                    [
                        'actions' => ['index', 'view', 'create', 'update','preview-file','jawaban','delete-lampiran'],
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

   public function actionJawaban($uuid)
    {
    $permohonan = $this->findModel($uuid);
    if (!$permohonan) {
        throw new NotFoundHttpException('Data permohonan tidak ditemukan.');
    }

    $model = JawabanPermohonan::findOne(['permohonan_id' => $permohonan->id]);
    if ($model === null) {
        $model = new JawabanPermohonan();
        $model->permohonan_id = $permohonan->id;
    }

    // Ambil lampiran lama dari database
    $existing = [];
    if (!$model->isNewRecord && !empty($model->lampiran)) {
        $existing = is_string($model->lampiran) ? json_decode($model->lampiran, true) : $model->lampiran;
    }

    if ($this->request->isPost) {
        $post = Yii::$app->request->post();
        $model->load($this->request->post());

        // Handle multiple file upload
        $files = UploadedFile::getInstancesByName('JawabanPermohonan[lampiran]');
        $newFiles = [];

        foreach ($files as $file) {
            $baseName = str_replace(' ', '_', $file->baseName); // Ganti spasi dengan underscore
            $filename = time() . '_' . $baseName . '.' . $file->extension;
            $path = Yii::getAlias('@webroot/uploads/jawaban/') . $filename;
            if ($file->saveAs($path)) {
                $newFiles[] = $filename;
            }
        }

        // Gabungkan lama + baru
        $allFiles = array_merge($existing, $newFiles);
        $model->lampiran = json_encode($allFiles);

        // set model untuk history
        $model->revisi_jawaban = $post['JawabanPermohonan']['revisi_jawaban'] ?? null;
        $model->catatan = $post['JawabanPermohonan']['catatan'] ?? null ;

        // set createdBy 
        if($model->isNewRecord){
            $model->created_by = Yii::$app->user->id;
        }

        if ($model->save(false)) {

            if(isset($post['JawabanPermohonan']['status'])){
                $statusJawaban = $post['JawabanPermohonan']['status'];
                    // jika revisi 
                if(isset($statusJawaban) && $statusJawaban == 'Revisi') {
                    $permohonan->addTracer('Diproses', 'Menunggu Revisi dari PIC PPID Dinas',  Yii::$app->user->id);
                    $model->addHistory($model->draft_jawaban, $model->revisi_jawaban, $model->catatan, Yii::$app->user->id);
                } else {
                    // $permohonan->addTracer($statusJawaban, 'Draf jawaban disetujui oleh PIC PPID Utama',  Yii::$app->user->id);
                    $permohonan->status_verifikasi = 'Diproses';
                    // $permohonan->verified_at = date('Y-m-d H:i:s');
                    // $permohonan->verified_by = Yii::$app->user->id;
                    if($permohonan->save(false)){
                        $permohonan->addTracer($permohonan->status_verifikasi, 'Draf jawaban disetujui oleh PPID Utama',  Yii::$app->user->id);
                    }
                   return $this->redirect(['update', 'uuid' => $permohonan->uuid]);
                }
            } else {
                $permohonan->addTracer('Diproses', 'Verifikasi Oleh PIC Utama',  Yii::$app->user->id);
            }
            Yii::$app->session->setFlash('success', 'Jawaban permohonan berhasil disimpan.');
            return $this->redirect(Yii::$app->request->referrer);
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
                // jika role ppid-dinas maka 
                if(Yii::$app->user->can("ppid-dinas")){
                $model->opd_id = Yii::$app->user->identity->profile->opd_id;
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
            
            $model->jenis_kelamin = ($post['PermohonanInformasi']['jenis_kelamin'] == '' ? $oldJK : $post['PermohonanInformasi']['jenis_kelamin']);
            
             if(Yii::$app->request->post('dokumen-lengkap') == 1) {
                $model->addTracer('Diproses', 'Verifikasi kelengkapan dokumen oleh Petugas', Yii::$app->user->id);
             }
            if(Yii::$app->request->post('perbaikan-dokumen') == 1) {
                $model->addTracer('Menunggu', 'Menunggu proses perbaikan kelengkapan dokumen oleh pemohon. '. $model->catatan_pemohon, Yii::$app->user->id);
            }

           if (isset($post['PermohonanInformasi']['status_verifikasi'])) {
                $userId = Yii::$app->user->id;
                $status = $post['PermohonanInformasi']['status_verifikasi'];
                $now = date('Y-m-d H:i:s');
                $model->verified_at = $now;
                $model->verified_by = $userId;

                if ($status === 'Disetujui') {
                    $model->tanggal_selesai = $now;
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
