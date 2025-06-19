<?php

namespace app\models\search;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\PermohonanInformasi as PermohonanInformasiModel;

/**
 * PermohonanInformasi represents the model behind the search form of `app\models\PermohonanInformasi`.
 */
class PermohonanInformasi extends PermohonanInformasiModel
{
    public $opd_id = [];
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'verified_by', 'created_by'], 'integer'],
            [['kode_permohonan','opd_id','tanggal_permohonan','jenis_kelamin','metode', 'kategori_permintaan', 'nik', 'nama_lengkap','nama_lembaga','nama_kelompok', 'ktp_pribadi', 'alamat', 'email', 'telepon', 'pekerjaan', 'rincian_informasi', 'tujuan_penggunaan', 'cara_memperoleh', 'salinan_informasi', 'cara_mendapatkan',  'status_verifikasi', 'verified_at', 'created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        if (Yii::$app->user->can("ppid-dinas")) {
            $opdId = Yii::$app->user->identity->profile->opd_id;

            $query = PermohonanInformasiModel::find()
                ->where(['like', 'opd_id', "\"$opdId\""]) // cari dalam string JSON
                ->orderBy(['nomor_urut' => SORT_DESC]);
        } else {
            $query = PermohonanInformasiModel::find()
                ->orderBy(['nomor_urut' => SORT_DESC]);
        }


        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'verified_by' => $this->verified_by,
            // 'verified_at' => $this->verified_at,
            // 'opd_id' => $this->opd_id,
            // 'tanggal_permohonan' => $this->tanggal_permohonan,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        if (!empty($this->opd_id)) {
            $query->andWhere([
                'or',
                ...array_map(fn($id) => ['like', 'opd_id', "\"$id\""], $this->opd_id)
            ]);
        }

        if (!empty($this->tanggal_permohonan) && strpos($this->tanggal_permohonan, ' - ') !== false) {
            [$start_date, $end_date] = explode(' - ', $this->tanggal_permohonan);
            $query->andFilterWhere(['between', 'tanggal_permohonan', $start_date, $end_date]);
        }
        if (!empty($this->verified_at) && strpos($this->verified_at, ' - ') !== false) {
            [$start_date, $end_date] = explode(' - ', $this->verified_at);

            // Pastikan format sesuai untuk timestamp
            $start_date = date('Y-m-d 00:00:00', strtotime($start_date));
            $end_date = date('Y-m-d 23:59:59', strtotime($end_date));

            $query->andFilterWhere(['between', 'verified_at', $start_date, $end_date]);
        }

        if (!empty($this->nama_lengkap)) {
            $query->andFilterWhere([
                'or',
                ['like', 'nama_lengkap', $this->nama_lengkap],
                ['like', 'nama_lembaga', $this->nama_lengkap],
                ['like', 'nama_kelompok', $this->nama_lengkap],
                ['like', 'nik', $this->nama_lengkap],
            ]);
        }

        if (!empty($this->kode_permohonan)) {
            $query->andFilterWhere([
                'or',
                ['like', 'kode_permohonan', $this->kode_permohonan],
                ['like', 'nomor_pendaftaran', $this->kode_permohonan],
            ]);
        }



        $query->andFilterWhere(['like', 'metode', $this->metode])
            ->andFilterWhere(['like', 'kategori_permintaan', $this->kategori_permintaan])
            ->andFilterWhere(['like', 'kode_permohonan', $this->kode_permohonan])
            // ->andFilterWhere(['like', 'nik', $this->nik])
            // ->andFilterWhere(['like', 'nama_lengkap', $this->nama_lengkap])
            ->andFilterWhere(['like', 'jenis_kelamin', $this->jenis_kelamin])
            ->andFilterWhere(['like', 'ktp_pribadi', $this->ktp_pribadi])
            ->andFilterWhere(['like', 'alamat', $this->alamat])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'telepon', $this->telepon])
            ->andFilterWhere(['like', 'pekerjaan', $this->pekerjaan])
            ->andFilterWhere(['like', 'rincian_informasi', $this->rincian_informasi])
            ->andFilterWhere(['like', 'tujuan_penggunaan', $this->tujuan_penggunaan])
            ->andFilterWhere(['like', 'cara_memperoleh', $this->cara_memperoleh])
            ->andFilterWhere(['like', 'salinan_informasi', $this->salinan_informasi])
            ->andFilterWhere(['like', 'cara_mendapatkan', $this->cara_mendapatkan])
            ->andFilterWhere(['like', 'status_verifikasi', $this->status_verifikasi]);

        return $dataProvider;
    }
}
