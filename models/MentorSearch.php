<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Mentor;

/**
 * MentorSearch represents the model behind the search form of `app\models\Mentor`.
 */
class MentorSearch extends Mentor
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'available_mon', 'available_tue', 'available_wed', 'available_thu', 'available_fri', 'available_sat', 'available_sun', 'meet_mentee', 'blocked'], 'integer'],
            [['name', 'details', 'interest', 'available_start', 'available_end', 'email', 'phone', 'created_at', 'updated_at'], 'safe'],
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
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Mentor::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'available_mon' => $this->available_mon,
            'available_tue' => $this->available_tue,
            'available_wed' => $this->available_wed,
            'available_thu' => $this->available_thu,
            'available_fri' => $this->available_fri,
            'available_sat' => $this->available_sat,
            'available_sun' => $this->available_sun,
            'meet_mentee' => $this->meet_mentee,
            'blocked' => $this->blocked,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'details', $this->details])
            ->andFilterWhere(['like', 'interest', $this->interest])
            ->andFilterWhere(['like', 'available_start', $this->available_start])
            ->andFilterWhere(['like', 'available_end', $this->available_end])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'phone', $this->phone]);

        return $dataProvider;
    }
}
