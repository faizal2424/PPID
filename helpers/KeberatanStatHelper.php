<?php

namespace app\helpers;

use Yii;
use app\models\KeberatanInformasi;
use yii\db\Expression;
use app\components\PpidHelper;
class KeberatanStatHelper
{
    /**
     * Total semua permohonan
     */
   public static function total($sidebar = null)
    {
        $statuses = $sidebar ? ['Diproses'] : ['Diproses', 'Disetujui'];

        $query = KeberatanInformasi::find()
            ->joinWith('permohonan') // penting untuk akses kolom dari relasi
            ->where(['keberatan_informasi.status' => $statuses]);

        if (PpidHelper::isPpidDinas()) {
            $opdId = Yii::$app->user->identity->profile->opd_id;
            if ($opdId !== null) {
                $query->andWhere(['permohonan_informasi.opd_id' => $opdId]);
            }
        }

        return $query->count();
    }


    /**
     * Total permohonan dengan status tertentu (misal: 'menunggu', 'disetujui', dll)
     */
    public static function totalByStatus($status)
    {
        return KeberatanInformasi::find()
            ->andWhere(['status_verifikasi' => $status])
            ->count();
    }

    /**
     * Total permohonan milik OPD yang sedang login (jika user terkait OPD)
     */
    public static function totalByOpd($status = null)
    {
        $query = KeberatanInformasi::find();

        // Cek apakah user punya OPD
        $profile = Yii::$app->user->identity->profile ?? null;
        if ($profile && $profile->opd_id) {
            $query->andWhere(['opd_id' => $profile->opd_id]);
        }

        if ($status !== null) {
            $query->andWhere(['status_verifikasi' => $status]);
        }

        return $query->count();
    }

    /**
     * Statistik ringkasan
     */
    public static function summary()
    {
        return [
            'total' => self::total(),
            'menunggu' => self::totalByStatus('menunggu'),
            'ditolak' => self::totalByStatus('ditolak'),
            'disetujui' => self::totalByStatus('disetujui'),
        ];
    }

    /**
     * Statistik jumlah per status untuk Chart
     * @param int|null $tahun
     * @param int|null $opdId
     */
    public static function countByStatus($tahun = null, $opdId = null)
    {
        $query = KeberatanInformasi::find()
            ->select(['status_verifikasi', 'COUNT(*) AS jumlah'])
            ->groupBy(['status_verifikasi']);

        if ($tahun) {
            $query->andWhere(['tahun' => $tahun]);
        }

        if ($opdId) {
            $query->andWhere(['opd_id' => $opdId]);
        }

        return $query->asArray()->all();
    }

    /**
     * Statistik bulanan (jumlah permohonan per bulan)
     * @param int $tahun
     * @param int|null $opdId
     */
    public static function countMonthly($tahun = null, $opdId = null)
    {
        $query = KeberatanInformasi::find()
            ->select([
                new Expression('MONTH(created_at) AS bulan'),
                new Expression('COUNT(*) AS jumlah')
            ])
            ->groupBy(['bulan'])
            ->orderBy(['bulan' => SORT_ASC]);

        if ($tahun) {
            $query->andWhere(new Expression('YEAR(created_at) = :tahun', [':tahun' => $tahun]));
        }

        if ($opdId) {
            $query->andWhere(['opd_id' => $opdId]);
        }

        return $query->asArray()->all();
    }
}
