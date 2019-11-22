<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "mentor".
 *
 * @property int $id
 * @property string $name
 * @property string $details
 * @property string $interest
 * @property int $available_mon
 * @property int $available_tue
 * @property int $available_wed
 * @property int $available_thu
 * @property int $available_fri
 * @property int $available_sat
 * @property int $available_sun
 * @property string $available_start
 * @property string $available_end
 * @property string $email
 * @property string $phone
 * @property int $meet_mentee
 * @property int $blocked
 * @property string $created_at
 * @property string $updated_at
 * @property string $gender
 */
class Mentor extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mentor';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'available_start', 'available_end', 'email', 'phone'], 'required'],
            [['details', 'interest'], 'string'],
            [['available_mon', 'available_tue', 'available_wed', 'available_thu', 'available_fri', 'available_sat', 'available_sun', 'meet_mentee', 'blocked'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'available_start', 'available_end', 'email'], 'string', 'max' => 250],
            [['phone'], 'string', 'max' => 12],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'details' => 'Mentor background and experience',
            'interest' => 'Interest',
            'available_mon' => 'Mon',
            'available_tue' => 'Tue',
            'available_wed' => 'Wed',
            'available_thu' => 'Thu',
            'available_fri' => 'Fri',
            'available_sat' => 'Sat',
            'available_sun' => 'Sun',
            'available_start' => 'Start',
            'available_end' => 'End',
            'email' => 'Email',
            'phone' => 'Phone',
            'meet_mentee' => 'Prefer to meet mentee physically',
            'blocked' => 'Blocked',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'gender' => 'Gender',
        ];
    }
}
