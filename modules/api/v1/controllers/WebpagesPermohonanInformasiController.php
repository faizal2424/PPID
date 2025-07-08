<?php

namespace app\modules\api\v1\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\Response;
use app\models\PermohonanInformasi;
use app\models\PermohonanTracer;
use app\models\KeberatanInformasi;
use yii\web\UploadedFile;
use app\components\EmailService;
use app\components\PpidHelper;
use app\models\Notification;
use yii\helpers\Url;

class WebpagesPermohonanInformasiController extends Controller
{
    public function behaviors()
    {
        return [
            'contentNegotiator' => [
                'class'   => \yii\filters\ContentNegotiator::class,
                'formats' => ['application/json' => Response::FORMAT_JSON],
            ],
        ];
    }

    public function actionCreate()
    {
        try {
            $post = Yii::$app->request->post();

            $model = new PermohonanInformasi();
            $kategori = $post['kategori_permintaan'] ?? null;

            // Penanganan file utama (KTP)
            $uploadedFile = UploadedFile::getInstanceByName('ktp_pribadi');
            if ($uploadedFile && !$uploadedFile->hasError) {
                $model->ktp_pribadi = file_get_contents($uploadedFile->tempName);
            }

            // Penanganan tambahan berdasarkan kategori
            if ($kategori === 'lembaga') {
                $model->nama_lembaga = $post['nama_lembaga'] ?? null;
                $akte = UploadedFile::getInstanceByName('akta_notaris');
                if ($akte && !$akte->hasError) {
                    $model->akta_notaris = file_get_contents($akte->tempName);
                }
            } elseif ($kategori === 'kelompok') {
                $model->nama_kelompok = $post['nama_kelompok'] ?? null;
                $kuasa = UploadedFile::getInstanceByName('surat_kuasa');
                if ($kuasa && !$kuasa->hasError) {
                    $model->surat_kuasa = file_get_contents($kuasa->tempName);
                }
            }

            $kategoriLabel = 'Tidak Diketahui';
            if ($kategori === 'lembaga') {
                $kategoriLabel = 'Lembaga / Organisasi';
            } elseif ($kategori === 'kelompok') {
                $kategoriLabel = 'Kelompok Orang';
            } elseif ($kategori === 'perorangan') {
                $kategoriLabel = 'Perorangan';
            }

            // Data utama
            $model->attributes = [
                'kategori_permintaan' => $kategoriLabel,
                'tanggal_permohonan' => date('Y-m-d'),
                'nik' => $post['nik'] ?? null,
                'nama_lengkap' => $post['nama_lengkap'] ?? null,
                'jenis_kelamin' => $post['jenis_kelamin'] ?? 'Other',
                'alamat' => $post['alamat'] ?? null,
                'email' => $post['email'] ?? null,
                'telepon' => $post['telepon'] ?? null,
                'pekerjaan' => $post['pekerjaan'] ?? null,
                'rincian_informasi' => $post['rincian_informasi'] ?? null,
                'tujuan_penggunaan' => $post['tujuan_penggunaan'] ?? null,
                'cara_memperoleh' => $post['cara_memperoleh'] ?? null,
                'salinan_informasi' => $post['salinan_informasi'] ?? null,
                'cara_mendapatkan' => $post['cara_mendapatkan'] ?? null,
                'status_verifikasi' => 'menunggu',
                'tahun' => date('Y'),
                'metode' => 'Online',
            ];

            if ($model->save(false)) {
                // sent email 
                // sent email ke Pemohon setelah berhasil create
                $nama = $model->nama_lengkap ?: ($model->nama_lembaga ?: $model->nama_kelompok);

                \Yii::info("Mengirim email permohonan diterima ke: {$model->email} untuk kode {$model->kode_permohonan} via API", __METHOD__);

            //     EmailService::send($model->email,'Permohonan Informasi Anda Telah Diterima','permohonan-terkirim', // view @app/mail/permohonan-terkirim.php
            // [
            //             'nama' => $nama,
            //             'kodePermohonan' => $model->kode_permohonan,
            //             'tanggalPermohonan' => PpidHelper::formatTanggalIndonesiaFull($model->tanggal_permohonan),
            //         ]
            //     );
                // send notification via online
                // $roles = ['ppid-utama', 'ppid-staff'];
                Notification::add(
                    'permohonan',
                    $model->id,
                    ['ppid-utama', 'ppid-staff'],
                    null, // <<-- otomatis berdasarkan role
                    'Permohonan baru ( '. $model->kode_permohonan.' ) ',
                    'menunggu',
                    true,
                    Url::to(['/permohonan-informasi/update', 'uuid' => $model->uuid])
                );


                return ['status' => 'success', 'id' => $model->id];
            }

            return ['status' => 'error', 'errors' => $model->getErrors()];
        } catch (\Throwable $e) {
            Yii::error($e->getMessage() . "\n" . $e->getTraceAsString(), __METHOD__);
            Yii::$app->response->statusCode = 500;
            return ['status' => 'exception', 'message' => $e->getMessage()];
        }
    }

   public function actionCreateKeberatan()
    {
        try {
            $post = Yii::$app->request->post();
            $dikuasakan = $post['dikuasakan'] ?? 0;

            $model = new KeberatanInformasi();

            // ✅ File utama: surat keberatan
            $suratKeberatan = UploadedFile::getInstanceByName('upload_surat_keberatan');
            if ($suratKeberatan && !$suratKeberatan->hasError) {
                $model->upload_surat_keberatan = file_get_contents($suratKeberatan->tempName);
            }

            // ✅ Handle data kuasa jika dikuasakan
            if ($dikuasakan == 1) {
                $model->nama_kuasa = $post['nama_kuasa'] ?? null;
                $model->alamat_kuasa = $post['alamat_kuasa'] ?? null;
                $model->telepon_kuasa = $post['telepon_kuasa'] ?? null;

                $identitasKuasa = UploadedFile::getInstanceByName('identitas_kuasa');
                $suratKuasa = UploadedFile::getInstanceByName('surat_kuasa');

                if ($identitasKuasa && !$identitasKuasa->hasError) {
                    $model->upload_identitas_kuasa = file_get_contents($identitasKuasa->tempName);
                }

                if ($suratKuasa && !$suratKuasa->hasError) {
                    $model->upload_surat_kuasa = file_get_contents($suratKuasa->tempName);
                }
            }

            // ✅ Alasan keberatan (dari Laravel, dikirim sebagai JSON string)
            // Laravel kirim sebagai JSON string (sudah aman UTF-8)
            $alasan = $post['alasan'] ?? '[]';

            // Decode JSON string dari Laravel
            $decodedAlasan = json_decode($alasan, true);

            // Validasi dan simpan langsung sebagai array (bukan encode lagi)
            if (is_array($decodedAlasan)) {
                $model->alasan = $decodedAlasan;
            }
            // ✅ Isian wajib
            $model->id_permohonan = $post['id_permohonan'] ?? null;
            $model->kronologi = $post['kronologi'] ?? null;
            $model->dikuasakan = $dikuasakan;
            $model->tahun = date('Y');
            $model->status = 'Diproses';

            if ($model->save(false)) {
                return [
                    'status' => 'success',
                    'id' => $model->id,
                    'kode_keberatan' => $model->kode_keberatan ?? null,
                ];
            }

            return [
                'status' => 'error',
                'errors' => $model->getErrors(),
            ];
        } catch (\Throwable $e) {
            Yii::error($e->getMessage() . "\n" . $e->getTraceAsString(), __METHOD__);
            Yii::$app->response->statusCode = 500;
            return [
                'status' => 'exception',
                'message' => $e->getMessage(),
            ];
        }
    }


    public function actionCheckPermohonan()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $nik = Yii::$app->request->post('nik');
        $kode = Yii::$app->request->post('kode_permohonan');
        $inJect = Yii::$app->request->post('from_keberatan');

        if($inJect == 1){
            // cek dulu apakah Permohonan informasi mempunyai Keberatan 
            // jika iyaa keluarkan me
        }

        $model = PermohonanInformasi::find()
            ->where(['nik' => $nik, 'kode_permohonan' => $kode])
            ->one();

        if (!$model) {
            return [
                'status' => 'error',
                'message' => 'Permohonan tidak ditemukan. Pastikan kode dan NIK benar ! '
            ];
        }

         // ✅ Jika dari form keberatan, cek apakah sudah ada pengajuan keberatan sebelumnya
        if ($inJect == 1) {
            $existingKeberatan = KeberatanInformasi::find()
                ->where(['id_permohonan' => $model->id])
                ->one();

            if ($existingKeberatan) {
                if ($existingKeberatan->status === 'Diproses') {
                    return [
                        'status' => 'duplicate',
                        'message' => 'Keberatan atas permohonan ini sedang diproses.'
                    ];
                } else {
                    return [
                        'status' => 'duplicate',
                        'message' => 'Keberatan atas permohonan ini sudah pernah diajukan.'
                    ];
                }
            }
        }


        // Ambil tracer terbaru berdasarkan field `change_at`
        $getTracer = PermohonanTracer::find()
            ->where(['permohonan_id' => $model->id])
            ->orderBy(['change_at' => SORT_DESC])
            ->one();

        return [
            'status' => 'success',
            'data' => [
                'nama' => !empty($model->nama_lengkap) ? $model->nama_lengkap
                        : (!empty($model->nama_lembaga) ? $model->nama_lembaga
                        : (!empty($model->nama_kelompok) ? $model->nama_kelompok : '-')),

                'kode' => $model->kode_permohonan,
                'id' => $model->id,
                'nik' => $model->nik,
                'tanggal' => $model->tanggal_permohonan,
                'kategori' => ucfirst($model->kategori_permintaan),
                'status_verifikasi' => $model->status_verifikasi,
                'statusAkhir' => $getTracer->catatan ?? null,
                'tanggalStatusAkhir' => $getTracer->change_at ?? null,
            ]
        ];
    }

    public function actionCheckKeberatan()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $nik = Yii::$app->request->post('nik');
        $kode = Yii::$app->request->post('kode_keberatan');

        // Ambil data keberatan berdasarkan kode
        $keberatan = KeberatanInformasi::find()->where(['kode_keberatan' => $kode])->one();

        if (!$keberatan || !$keberatan->permohonan) {
            return [
                'status' => 'error',
                'message' => 'Data keberatan tidak ditemukan atau tidak valid. Cek kembali NIK dan kode Anda !'
            ];
        }

        // Cek apakah NIK cocok dan status permohonan ditolak
        $permohonan = $keberatan->permohonan;

        if ($permohonan->nik !== $nik || $permohonan->status_verifikasi !== 'Ditolak') {
            return [
                'status' => 'error',
                'message' => 'Permohonan tidak ditemukan atau tidak sesuai. Cek kembali NIK dan Kode Anda ! '
            ];
        }

        // Ambil tracer terbaru
        $getTracer = PermohonanTracer::find()
            ->where(['permohonan_id' => $permohonan->id])
            ->orderBy(['change_at' => SORT_DESC])
            ->one();

        return [
            'status' => 'success',
            'data' => [
                'nama' => $permohonan->nama_lengkap
                        ?? $permohonan->nama_lembaga
                        ?? $permohonan->nama_kelompok
                        ?? '-',
                'kode' => $keberatan->kode_keberatan,
                'nik' => $permohonan->nik,
                'tanggal' => $keberatan->created_at,
                'status_verifikasi' => $keberatan->status,
                'statusAkhir' => 'Permohonan sedang diproses oleh Petugas',
                'tanggalStatusAkhir' => $keberatan->updated_at,
            ]
        ];
    }

}
