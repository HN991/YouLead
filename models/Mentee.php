<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "mentee".
 *
 * @property int $id
 * @property string $name
 * @property int $age
 * @property string $address
 * @property string $nic
 * @property string $pv
 * @property string $company
 * @property int $employees_count
 * @property string $fb
 * @property string $ln
 * @property string $tw
 * @property string $email
 * @property string $phone
 * @property int $blocked
 * @property string $created_at
 * @property string $updated_at
 * @property string $about_business
 * @property string $help_with
 * @property string $special_requests
 * @property string $gender
 */
class Mentee extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mentee';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'age', 'nic', 'address', 'phone'], 'required'],
            [['age', 'employees_count', 'blocked'], 'integer'],
            [['address', 'about_business', 'help_with', 'special_requests'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'fb', 'ln', 'tw', 'email'], 'string', 'max' => 250],
            [['nic', 'pv', 'company'], 'string', 'max' => 255],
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
            'age' => 'Age',
            'address' => 'Address',
            'nic' => 'NIC',
            'pv' => 'PV number',
            'company' => 'Company',
            'employees_count' => 'Employees Count',
            'fb' => 'Facebook',
            'ln' => 'Linkdin',
            'tw' => 'Tweeter',
            'email' => 'Email',
            'phone' => 'Phone',
            'blocked' => 'Blocked',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'about_business' => 'About Business',
            'help_with' => 'Help With',
            'special_requests' => 'Special Requests',
            'gender' => 'Gender',
        ];
    }
}
