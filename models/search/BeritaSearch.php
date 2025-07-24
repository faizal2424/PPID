<?php

namespace app\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Berita;
use yii\db\Expression;

class BeritaSearch extends Berita
{
    public $tag; // untuk filter berdasarkan tag

    public function rules(): array
    {
        return [
            [['id', 'kategori_id'], 'integer'],
            [['judul', 'slug', 'isi', 'status', 'highlight', 'meta_keywords', 'tag'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search($params): ActiveDataProvider
    {
        $query = Berita::find()->alias('b')
            ->joinWith(['kategori k'])        // eager load kategori
            ->joinWith(['tags t'])            // eager load tags
            ->with(['tags', 'kategori']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['tanggal_publish' => SORT_DESC]],
            // 'pagination' => ['pageSize' => 10],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Filter dasar
        $query->andFilterWhere([
            'b.id' => $this->id,
            'b.kategori_id' => $this->kategori_id,
        ]);

        $query
            ->andFilterWhere(['like', 'b.judul', $this->judul])
            ->andFilterWhere(['like', 'b.slug', $this->slug])
            ->andFilterWhere(['like', 'b.isi', $this->isi])
            ->andFilterWhere(['like', 'b.status', $this->status])
            ->andFilterWhere(['like', 'b.highlight', $this->highlight])
            ->andFilterWhere(['like', 'b.meta_keywords', $this->meta_keywords]);

        // Filter berdasarkan nama tag
        if (!empty($this->tag)) {
            $query->andFilterWhere(['like', 't.nama', $this->tag]);
        }

        return $dataProvider;
    }

    public function attributeLabels(): array
    {
        return [
            'tag' => 'Tag',
        ];
    }
}
