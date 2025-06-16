<?php

namespace app\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\KeberatanInformasi as KeberatanInformasiModel;
use Yii;
/**
 * KeberatanInformasi represents the model behind the search form of `app\models\KeberatanInformasi`.
 */
class KeberatanInformasi extends KeberatanInformasiModel
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'id_permohonan', 'dikuasakan'], 'integer'],
            [['alasan', 'kronologi', 'upload_surat_keberatan', 'nama_kuasa', 'alamat_kuasa', 'telepon_kuasa', 'upload_identitas_kuasa', 'upload_surat_kuasa', 'created_at', 'updated_at','kode_keberatan'], 'safe'],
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
       if (Yii::$app->user->can('ppid-dinas')) {
            $opdId = Yii::$app->user->identity->profile->opd_id;

            $query = KeberatanInformasiModel::find()
                ->joinWith('permohonan') // pastikan relasi getPermohonan() tersedia
                ->where(['permohonan_informasi.opd_id' => $opdId])
                ->orderBy(['keberatan_informasi.created_at' => SORT_DESC]);
        } else {
            $query = KeberatanInformasiModel::find()
                ->orderBy(['keberatan_informasi.created_at' => SORT_DESC]);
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
            'id_permohonan' => $this->id_permohonan,
            'dikuasakan' => $this->dikuasakan,
            // 'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        if (!empty($this->created_at) && strpos($this->created_at, ' - ') !== false) {
            [$start_date, $end_date] = explode(' - ', $this->created_at);

            // Pastikan format sesuai untuk timestamp
            $start_date = date('Y-m-d 00:00:00', strtotime($start_date));
            $end_date = date('Y-m-d 23:59:59', strtotime($end_date));

            $query->andFilterWhere(['between', 'created_at', $start_date, $end_date]);
        }

        $query->andFilterWhere(['like', 'alasan', $this->alasan])
            ->andFilterWhere(['like', 'kode_keberatan', $this->kode_keberatan])
            ->andFilterWhere(['like', 'kronologi', $this->kronologi])
            ->andFilterWhere(['like', 'upload_surat_keberatan', $this->upload_surat_keberatan])
            ->andFilterWhere(['like', 'nama_kuasa', $this->nama_kuasa])
            ->andFilterWhere(['like', 'alamat_kuasa', $this->alamat_kuasa])
            ->andFilterWhere(['like', 'telepon_kuasa', $this->telepon_kuasa])
            ->andFilterWhere(['like', 'upload_identitas_kuasa', $this->upload_identitas_kuasa])
            ->andFilterWhere(['like', 'upload_surat_kuasa', $this->upload_surat_kuasa]);

        return $dataProvider;
    }
}
