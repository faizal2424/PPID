<?php

namespace app\components;

use Yii;
use yii\web\UploadedFile;
use kartik\file\FileInput;
use yii\helpers\Url;
class PpidHelper
{
    public static function isPpidDinas()
    {
        return Yii::$app->user->can('ppid-dinas');
    }

    public static function isNotPpidDinas()
    {
        return !self::isPpidDinas();
    }

    public static function isPpidUtama()
    {
        return Yii::$app->user->can('ppid-utama');
    }

    public static function isPpidStaff()
    {
        return Yii::$app->user->can('ppid-staff');
    }

    public static function getDraftTemplate($model)
    {
        $template = <<<HTML
    Sehubungan dengan permohonan informasi publik yang diajukan secara <strong>online</strong> melalui portal resmi Pejabat Pengelola Informasi dan Dokumentasi (PPID) Kabupaten Semarang dengan kode permohonan <strong>{kode}</strong> pada tanggal <strong>{tanggal}</strong>, kami sampaikan hal sebagai berikut: <br><br>

    Berdasarkan informasi yang disampaikan oleh <strong>{opd}</strong>, permintaan informasi yang Saudara/i ajukan <strong>dapat dipenuhi</strong> dan informasi tersebut telah terlampir bersama email ini .<br>

    Apabila terdapat pertanyaan lebih lanjut, Saudara/i dapat menghubungi kami melalui kontak resmi PPID Kabupaten Semarang atau mengunjungi langsung kantor layanan informasi.

    Demikian disampaikan. Atas perhatian dan kerjasamanya, kami ucapkan terima kasih.
    <br><br>
    Hormat kami,<br>
    <strong>Pejabat Pengelola Informasi dan Dokumentasi (PPID)</strong><br>
    Pemerintah Kabupaten Semarang
    HTML;

        return strtr($template, [
            '{kode}' => $model->permohonan->kode_permohonan,
            '{tanggal}' => Yii::$app->formatter->asDate($model->permohonan->tanggal_permohonan, 'long'),
            '{opd}' => $model->permohonan->opd->nama_opd ?? 'OPD terkait',
        ]);
    }

    public static function handleFileUpload($model, $attribute, $oldValue) {
        $uploadedFile = UploadedFile::getInstance($model, $attribute);
        return $uploadedFile ? file_get_contents($uploadedFile->tempName) : $oldValue;
    }

    static function renderFileInput($form, $model, $attribute, $label, $disabled = false)
    {
        $initialPreview = [];
        $initialPreviewConfig = [];

        if (!$model->isNewRecord && $model->$attribute) {
            $initialPreview = [Url::to(['/permohonan-informasi/preview-file', 'uuid' => $model->uuid, 'jenis' => $attribute])];
            $initialPreviewConfig = [[
                'caption' => $label,
                'key' => $model->uuid,
                'type' => $model->getMimeTypeForPreview($attribute),
                'downloadUrl' => Url::to(['/permohonan-informasi/preview-file', 'uuid' => $model->uuid, 'jenis' => $attribute]),
            ]];
        }

        return $form->field($model, $attribute)->widget(FileInput::class, [
            'options' => [
                'accept' => '.pdf,image/*',
                'disabled' => $disabled,
            ],
            'pluginOptions' => [
                'allowedFileExtensions' => ['pdf', 'jpg', 'jpeg', 'png'],
                'maxFileSize' => 2048,
                'showUpload' => false,
                'showPreview' => true,
                'initialPreviewAsData' => true,
                'initialCaption' => $model->isNewRecord ? '' : 'File sudah ada (unggah baru untuk mengganti)',
                'initialPreview' => $initialPreview,
                'initialPreviewConfig' => $initialPreviewConfig,
            ],
        ]);
    }


    public static function getStatusBadgeClass($status)
    {
        switch ($status) {
            case 'Ditolak':
                return 'bg-danger';
            case 'Diproses':
                return 'bg-primary';
            case 'Disetujui':
                return 'bg-success';
            case 'Menunggu':
                return 'bg-warning text-dark';
            default:
                return 'bg-secondary';
        }
    }

    public static function toIndoRelative($timestamp)
    {
        $timezone = new \DateTimeZone('Asia/Jakarta'); // Sesuaikan dengan zona kamu
        $now = new \DateTime('now', $timezone);
        $time = new \DateTime($timestamp, $timezone);

        $diff = $now->getTimestamp() - $time->getTimestamp();

        if ($diff < 60) {
            return 'baru saja';
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . ' menit yang lalu';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' jam yang lalu';
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' hari yang lalu';
        } else {
            return Yii::$app->formatter->asDate($timestamp, 'd MMM yyyy');
        }
    }

    public static function formatTanggalIndonesiaFull($tanggal)
    {
        if (empty($tanggal)) {
            return '-';
        }

        $hariIndo = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu'
        ];

        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        try {
            $date = new \DateTime($tanggal);
            $hari = $hariIndo[$date->format('l')];
            $tanggal = (int)$date->format('d');
            $bulan = $bulanIndo[(int)$date->format('m')];
            $tahun = $date->format('Y');

            return "{$hari}, {$tanggal} {$bulan} {$tahun}";
        } catch (\Exception $e) {
            Yii::error("Format tanggal invalid: $tanggal | " . $e->getMessage(), __METHOD__);
            return $tanggal;
        }
    }





    // Tambahkan helper lainnya sesuai kebutuhan
}
