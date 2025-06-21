<?php
namespace app\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Profile;
class ProfilePicSearch extends Profile
{
    public $username;
    public $nama_opd;

    public function rules()
    {
        return [
            [['name', 'username', 'nama_opd','nomor_wa_pic'], 'safe'],
            [['is_verified'], 'integer'],
        ];
    }

    public function search($params)
    {
        $query = Profile::find()
            ->alias('p')
            ->joinWith(['user u', 'opd o'])
            ->join('INNER JOIN', 'auth_assignment a', 'a.user_id = u.id')
            ->where(['a.item_name' => 'ppid-dinas'])
            ->andWhere(['IS NOT', 'p.opd_id', null])
            ->orderBy(['p.is_verified' => SORT_ASC, 'p.verified_at' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);

        $dataProvider->sort->attributes['username'] = [
            'asc' => ['u.username' => SORT_ASC],
            'desc' => ['u.username' => SORT_DESC],
        ];

        $dataProvider->sort->attributes['nama_opd'] = [
            'asc' => ['o.nama_opd' => SORT_ASC],
            'desc' => ['o.nama_opd' => SORT_DESC],
        ];

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['like', 'p.name', $this->name])
              ->andFilterWhere(['like', 'p.nomor_wa_pic', $this->nomor_wa_pic])
              ->andFilterWhere(['like', 'u.username', $this->username])
              ->andFilterWhere(['like', 'o.nama_opd', $this->nama_opd])
              ->andFilterWhere(['p.is_verified' => $this->is_verified]);

        return $dataProvider;
    }
}
