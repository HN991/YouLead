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
            [['details', 'interest'], 'string'],
            [['available_mon', 'available_tue', 'available_wed', 'available_thu', 'available_fri', 'available_sat', 'available_sun', 'meet_mentee', 'blocked'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'available_start', 'available_end', 'email'], 'string', 'max' => 250],
            [['phone'], 'string', 'max' => 12],
            [['gender'], 'string', 'max' => 15],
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
            'details' => 'Details',
            'interest' => 'Interest',
            'available_mon' => 'Available Mon',
            'available_tue' => 'Available Tue',
            'available_wed' => 'Available Wed',
            'available_thu' => 'Available Thu',
            'available_fri' => 'Available Fri',
            'available_sat' => 'Available Sat',
            'available_sun' => 'Available Sun',
            'available_start' => 'Available Start',
            'available_end' => 'Available End',
            'email' => 'Email',
            'phone' => 'Phone',
            'meet_mentee' => 'Meet Mentee',
            'blocked' => 'Blocked',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'gender' => 'Gender',
        ];
    }
}
