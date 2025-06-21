<?php
namespace app\modules\api\v1\controllers;

use yii\rest\Controller;
use Yii;
use yii\web\Response;
use app\models\VisitorStats;

class VisitorStatsController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    /**
     * POST /api/visitor-stats
     * Simpan data kunjungan
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;

        // Cegah spam: hanya satu kali per IP per hari
        $today = date('Y-m-d');
        $exists = VisitorStats::find()
            ->where(['ip_address' => $request->post('userIP')])
            ->andWhere(['type' => $request->post('userType')])
            ->andWhere(['>=', 'visit_time', "$today 00:00:00"])
            ->andWhere(['<=', 'visit_time', "$today 23:59:59"])
            ->exists();

        if ($exists) {
            return ['message' => 'Already logged today'];
        }

        $model = new VisitorStats();
        $model->type =  $request->post('userType');
        $model->ip_address = $request->post('userIP');
        $model->user_agent = $request->post('userAgent');
        $model->url = $request->post('url', Yii::$app->request->referrer ?? '');
        $model->referer = $request->post('referer', Yii::$app->request->referrer ?? '');
        $model->visit_time = date('Y-m-d H:i:s');

        if ($model->save(false)) {
            return ['message' => 'Logged', 'id' => $model->id];
        }

        return ['error' => 'Failed to log visitor', 'details' => $model->errors];
    }

    /**
     * GET /api/visitor-stats?month=2025-06
     * or     /api/visitor-stats?month=2025-06&count=1&type=backend
     */
    public function actionIndex($month = null, $count = null, $type = null)
    {
        $query = VisitorStats::find();
        // Jika hanya ingin hitungan (GET ?count=1&month=YYYY-MM)
        if ($month) {
            $query->andWhere(new \yii\db\Expression("DATE_FORMAT(visit_time, '%Y-%m') = :month", [':month' => $month]));
        }

        if ($type) {
            $query->andWhere(['type' => $type]);
        }


        if ($count) {
            $total = $query->count();
            return ['count' => (int) $total];
        }

        return $query
            ->orderBy(['visit_time' => SORT_DESC])
            ->limit(100)
            ->asArray()
            ->all();
    }

    /**
     * Endpoint: /api/visitor-stats/dashboard
     * GET parameter:
     * - type: day, month, year, custom
     * - start: yyyy-mm-dd (optional if custom)
     * - end: yyyy-mm-dd (optional if custom)
     */
    public function actionDashboard($type = 'month', $start = null, $end = null)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $query = VisitorStats::find()->where(['type' => ['Frontend']]); // bisa backend , frontend

        $map = [];
        $labels = [];
        $values = [];
        date_default_timezone_set('Asia/Jakarta');
        switch ($type) {
            case 'day':
                $today = date('Y-m-d');
                $query->andWhere(['DATE(visit_time)' => $today]);

                // Inisialisasi map jam: 00:00 s/d 23:00
                for ($h = 0; $h < 24; $h++) {
                    $label = sprintf('%02d:00', $h);
                    $map[$label] = 0;
                }

                $rows = $query
                    ->select([
                        new \yii\db\Expression("DATE_FORMAT(visit_time, '%H:00') AS label"),
                        new \yii\db\Expression("COUNT(*) AS total")
                    ])
                    ->groupBy(['label'])
                    ->orderBy(['label' => SORT_ASC])
                    ->asArray()
                    ->all();

                foreach ($rows as $row) {
                    $map[$row['label']] = (int) $row['total'];
                }

                $labels = array_keys($map);
                $values = array_values($map);
                break;


            case 'year':
                $year = date('Y');
                $query->andWhere(new \yii\db\Expression("YEAR(visit_time) = :year", [':year' => $year]));

                // Buat label Jan - Dec
                for ($m = 1; $m <= 12; $m++) {
                    $label = date('F', mktime(0, 0, 0, $m, 1));
                    $map[$label] = 0;
                }

                $rows = $query
                    ->select([
                        new \yii\db\Expression("DATE_FORMAT(visit_time, '%M') AS label"),
                        new \yii\db\Expression("COUNT(*) AS total")
                    ])
                    ->groupBy('label')
                    ->asArray()
                    ->all();

                break;

            case 'custom':
                if (!$start || !$end) {
                    Yii::$app->response->statusCode = 400;
                    return ['error' => 'Start dan End date harus diisi untuk filter custom'];
                }
                $query->andWhere(['between', 'DATE(visit_time)', $start, $end]);

                // Generate label per hari
                $period = new \DatePeriod(
                    new \DateTime($start),
                    new \DateInterval('P1D'),
                    (new \DateTime($end))->modify('+1 day')
                );
                foreach ($period as $date) {
                    $label = $date->format('d M');
                    $map[$label] = 0;
                }

                $rows = $query
                    ->select([
                        new \yii\db\Expression("DATE_FORMAT(visit_time, '%d %b') AS label"),
                        new \yii\db\Expression("COUNT(*) AS total")
                    ])
                    ->groupBy('label')
                    ->asArray()
                    ->all();

                break;

            case 'month':
            default:
                $month = date('Y-m');
                $query->andWhere(new \yii\db\Expression("DATE_FORMAT(visit_time, '%Y-%m') = :month", [':month' => $month]));

                $daysInMonth = date('t');
                for ($d = 1; $d <= $daysInMonth; $d++) {
                    $label = date('d M', strtotime(date("Y-m") . "-$d"));
                    $map[$label] = 0;
                }

                $rows = $query
                    ->select([
                        new \yii\db\Expression("DATE_FORMAT(visit_time, '%d %b') AS label"),
                        new \yii\db\Expression("COUNT(*) AS total")
                    ])
                    ->groupBy('label')
                    ->asArray()
                    ->all();

                break;
        }

        // Masukkan hasil query ke map
        foreach ($rows as $row) {
            $label = $row['label'];
            $map[$label] = (int) $row['total'];
        }

        $labels = array_keys($map);
        $values = array_values($map);

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }

}
