<?php

namespace app\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\InformasiPublikInstansi;
use app\components\PpidHelper;
use Yii;
/**
 * DipInstansi represents the model behind the search form of `app\models\InformasiPublikInstansi`.
 */
class DipInstansi extends InformasiPublikInstansi
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'kategori_id','sub_kategori_id'], 'integer'],
            [['judul', 'isi_informasi', 'pejabat_menguasai', 'penanggung_jawab', 'waktu_pembuatan', 'bentuk_informasi', 'waktu_penyimpanan', 'jenis_media', 'created_at', 'updated_at'], 'safe'],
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
        $query = InformasiPublikInstansi::find();

        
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
            'kategori_id' => $this->kategori_id,
            'sub_kategori_id' => $this->sub_kategori_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'judul', $this->judul])
            ->andFilterWhere(['like', 'isi_informasi', $this->isi_informasi])
            ->andFilterWhere(['like', 'pejabat_menguasai', $this->pejabat_menguasai])
            ->andFilterWhere(['like', 'penanggung_jawab', $this->penanggung_jawab])
            ->andFilterWhere(['like', 'waktu_pembuatan', $this->waktu_pembuatan])
            ->andFilterWhere(['like', 'bentuk_informasi', $this->bentuk_informasi])
            ->andFilterWhere(['like', 'waktu_penyimpanan', $this->waktu_penyimpanan])
            ->andFilterWhere(['like', 'jenis_media', $this->jenis_media]);

        return $dataProvider;
    }
}
