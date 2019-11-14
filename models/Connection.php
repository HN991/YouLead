<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "connection".
 *
 * @property int $id
 * @property int $mentor
 * @property int $mentee
 * @property string $status
 * @property string $connect_date
 * @property string $remark
 * @property string $created_at
 * @property string $updated_at
 */
class Connection extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'connection';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['mentor', 'mentee'], 'integer'],
            [['connect_date', 'created_at', 'updated_at'], 'safe'],
            [['remark'], 'string'],
            [['status'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'mentor' => 'Mentor',
            'mentee' => 'Mentee',
            'status' => 'Status',
            'connect_date' => 'Connect Date',
            'remark' => 'Remark',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
