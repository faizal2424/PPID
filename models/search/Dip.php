<?php

namespace app\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\DaftarInformasiPublik;
use app\components\PpidHelper;
use Yii;
/**
 * Dip represents the model behind the search form of `app\models\DaftarInformasiPublik`.
 */
class Dip extends DaftarInformasiPublik
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'fk_opd', 'dibuat_oleh', 'jumlah_view', 'jumlah_download'], 'integer'],
            [['nama_dokumen', 'tanggal_dibuat', 'update_at', 'tipe_dokumen', 'tahun_dokumen', 'link_url', 'file_name', 'file_size', 'file_type', 'file_mime'], 'safe'],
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
        $query = DaftarInformasiPublik::find();
        // Jika PPID Dinas, filter hanya data milik OPD terkait
        if (PpidHelper::isPpidDinas()) {
            $userOpdId = Yii::$app->user->identity->profile->opd_id ?? null;
            if ($userOpdId !== null) {
                $query->andWhere(['fk_opd' => $userOpdId]);
            } else {
                // Jika tidak punya opd_id, jangan tampilkan data apapun
                $query->andWhere('0=1');
            }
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
            'fk_opd' => $this->fk_opd,
            'tanggal_dibuat' => $this->tanggal_dibuat,
            'update_at' => $this->update_at,
            'dibuat_oleh' => $this->dibuat_oleh,
            'tahun_dokumen' => $this->tahun_dokumen,
            'jumlah_view' => $this->jumlah_view,
            'jumlah_download' => $this->jumlah_download,
        ]);

        $query->andFilterWhere(['like', 'nama_dokumen', $this->nama_dokumen])
            ->andFilterWhere(['like', 'tipe_dokumen', $this->tipe_dokumen])
            ->andFilterWhere(['like', 'link_url', $this->link_url])
            ->andFilterWhere(['like', 'file_name', $this->file_name])
            ->andFilterWhere(['like', 'file_size', $this->file_size])
            ->andFilterWhere(['like', 'file_type', $this->file_type])
            ->andFilterWhere(['like', 'file_mime', $this->file_mime]);

        return $dataProvider;
    }
}
