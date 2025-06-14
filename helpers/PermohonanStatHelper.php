<?php

namespace app\helpers;

use Yii;
use app\models\PermohonanInformasi;
use app\components\PpidHelper;
use yii\db\Expression;

class PermohonanStatHelper
{
    /**
     * Total semua permohonan
     */
    public static function total($sidebar = null)
    {
        $statuses = $sidebar ? ['Menunggu', 'Diproses'] : ['Menunggu', 'Diproses', 'Disetujui', 'Ditolak'];

        $query = PermohonanInformasi::find()->andWhere(['status_verifikasi' => $statuses]);

        if (PpidHelper::isPpidDinas()) {
            $opdId = Yii::$app->user->identity->profile->opd_id;
            if ($opdId !== null) {
                $query->andWhere(['opd_id' => $opdId]);
            }
        }

        return $query->count();
    }

    /**
     * Total permohonan dengan status tertentu (misal: 'menunggu', 'disetujui', dll)
     */
    public static function totalByStatus($status)
    {
        $query = PermohonanInformasi::find()
            ->andWhere(['status_verifikasi' => $status]);

        if (PpidHelper::isPpidDinas()) {
            $opdIdSet = Yii::$app->user->identity->profile->opd_id;
            if ($opdIdSet !== null) {
                $query->andWhere(['opd_id' => $opdIdSet]);
            }
        }
        return $query->count();
    }

    /**
     * Total permohonan milik OPD yang sedang login (jika user terkait OPD)
     */
    public static function totalByOpd($status = null)
    {
        $query = PermohonanInformasi::find();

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
            'diproses' => self::totalByStatus(['menunggu', 'diproses']),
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
        $query = PermohonanInformasi::find()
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
        $query = PermohonanInformasi::find()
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

    public static function countMonthlyByStatus($tahun = null, $opdId = null)
    {
        $query = PermohonanInformasi::find()
            ->select([
                new Expression('MONTH(tanggal_permohonan) AS bulan'),
                'status_verifikasi',
                new Expression('COUNT(*) AS jumlah')
            ])
            ->groupBy(['bulan', 'status_verifikasi'])
            ->orderBy(['bulan' => SORT_ASC]);

        if ($tahun) {
            $query->andWhere(new Expression('YEAR(tanggal_permohonan) = :tahun', [':tahun' => $tahun]));
        }

        if ($opdId) {
            $query->andWhere(['opd_id' => $opdId]);
        }

        return $query->asArray()->all();
    }


    public static function avgProcessTimeMonthly($tahun = null, $opdId = null)
    {
        $query = PermohonanInformasi::find()
            ->select([
                new Expression('MONTH(tanggal_permohonan) AS bulan'),
                new Expression('AVG(DATEDIFF(tanggal_selesai, tanggal_permohonan)) AS rata_hari')
            ])
            ->andWhere(['not', ['tanggal_selesai' => null]])
            ->groupBy(['bulan'])
            ->orderBy(['bulan' => SORT_ASC]);

        if ($tahun) {
            $query->andWhere(new Expression('YEAR(tanggal_permohonan) = :tahun', [':tahun' => $tahun]));
        }

        if ($opdId) {
            $query->andWhere(['opd_id' => $opdId]);
        }

        return $query->asArray()->all();
    }

    public static function getStatistikPermohonanSelesaiBulanan()
    {
        $data = (new \yii\db\Query())
            ->select([
                'bulan' => new Expression("DATE_FORMAT(created_at, '%b')"),
                'jumlah' => new Expression("COUNT(*)")
            ])
            ->from(PermohonanInformasi::tableName())
            ->where(['status_verifikasi' => 'Disetujui']) // Selesai = Disetujui
            ->andWhere(['>=', 'tanggal_selesai', new Expression("DATE_SUB(CURDATE(), INTERVAL 6 MONTH)")])
            ->groupBy(new Expression("DATE_FORMAT(tanggal_selesai, '%Y-%m')"))
            ->orderBy(new Expression("DATE_FORMAT(tanggal_selesai, '%Y-%m')"))
            ->all();

        return $data;
    }

}
