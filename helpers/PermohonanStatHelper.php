<?php

namespace app\helpers;

use Yii;
use app\models\PermohonanInformasi;
use app\components\PpidHelper;
use yii\db\Expression;
use DateTime;
class PermohonanStatHelper
{
    /**
     * Total semua permohonan
     */
   public static function total($sidebar = null)
    {
        $statuses = $sidebar
            ? ['Menunggu', 'Diproses']
            : ['Menunggu', 'Diproses', 'Disetujui', 'Ditolak'];

        $query = PermohonanInformasi::find()
            ->andWhere(['status_verifikasi' => $statuses]);

        if (PpidHelper::isPpidDinas()) {
            $opdId = Yii::$app->user->identity->profile->opd_id;
            
            if ($opdId !== null) {
                $query->andWhere("opd_id IS NOT NULL AND opd_id != ''");
                $query->andWhere(new \yii\db\Expression("JSON_CONTAINS(opd_id, :opdId)"), [
                    ':opdId' => json_encode((string)$opdId),
                ]);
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
                // JSON_CONTAINS untuk JSON array string
                $query->andWhere("opd_id IS NOT NULL AND opd_id != ''");
                $query->andWhere(new \yii\db\Expression("JSON_CONTAINS(opd_id, :opdId)"), [
                    ':opdId' => json_encode((string)$opdIdSet),
                ]);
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
            // Gunakan JSON_CONTAINS untuk mencocokkan string ID OPD di array JSON
            $query->andWhere(new \yii\db\Expression("JSON_CONTAINS(opd_id, :opdId)"), [
                ':opdId' => json_encode((string)$profile->opd_id),
            ]);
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

        $query = self::addJsonOpdFilter($query, $opdId);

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

        $query = self::addJsonOpdFilter($query, $opdId);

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

        $query = self::addJsonOpdFilter($query, $opdId);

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

        $query = self::addJsonOpdFilter($query, $opdId);

        return $query->asArray()->all();
    }

    public static function addJsonOpdFilter($query, $opdId)
    {
        if ($opdId) {
            $query->andWhere("opd_id IS NOT NULL AND opd_id != ''");
            $query->andWhere(new \yii\db\Expression("JSON_CONTAINS(opd_id, :opdId)"), [
                ':opdId' => json_encode((string)$opdId),
            ]);
        }
        return $query;
    }


    public static function getStatistikPermohonanSelesai($tipe = '6bulan', $tahun = null)
    {
        $db = \Yii::$app->db;
        $query = (new \yii\db\Query())
            ->select([
                'kode' => new Expression("DATE_FORMAT(tanggal_selesai, '%Y-%m')"),
                'jumlah' => new Expression("COUNT(*)")
            ])
            ->from('permohonan_informasi')
            ->where(['status_verifikasi' => 'Disetujui']);

        $now = new \DateTime();
        $tahun = $tahun ?: $now->format('Y');

        switch ($tipe) {
            case 'triwulan1':
                $start = "$tahun-01-01";
                $end   = "$tahun-03-31";
                break;
            case 'triwulan2':
                $start = "$tahun-04-01";
                $end   = "$tahun-06-30";
                break;
            case 'triwulan3':
                $start = "$tahun-07-01";
                $end   = "$tahun-09-30";
                break;
            case 'triwulan4':
                $start = "$tahun-10-01";
                $end   = "$tahun-12-31";
                break;
            case 'tahun':
                $start = "$tahun-01-01";
                $end   = "$tahun-12-31";
                break;
            case '6bulan':
            default:
                $start = (clone $now)->modify('-5 months')->format('Y-m-01');
                $end   = $now->format('Y-m-t');
                break;
        }

        $query->andWhere(['between', 'tanggal_selesai', $start, $end])
            ->groupBy(new Expression("DATE_FORMAT(tanggal_selesai, '%Y-%m')"))
            ->orderBy(new Expression("DATE_FORMAT(tanggal_selesai, '%Y-%m')"));

        $result = $query->all($db);

        // Petakan data by bulan
        $dataMap = [];
        foreach ($result as $row) {
            $tanggal = \DateTime::createFromFormat('Y-m', $row['kode']);
            $dataMap[$row['kode']] = [
                'bulan' => $tanggal->format('M Y'),
                'jumlah' => (int)$row['jumlah'],
            ];
        }

        // Hitung range bulan yang relevan
        $startDate = new \DateTime($start);
        $endDate   = new \DateTime($end);
        $endDate->modify('first day of next month');

        $period = new \DatePeriod($startDate, new \DateInterval('P1M'), $endDate);

        $final = [];
        foreach ($period as $date) {
            $kode = $date->format('Y-m');
            $bulan = $date->format('M Y');

            if (isset($dataMap[$kode])) {
                $final[] = $dataMap[$kode];
            } else {
                $final[] = [
                    'bulan' => $bulan,
                    'jumlah' => 0,
                ];
            }
        }

        return $final;
    }

}
