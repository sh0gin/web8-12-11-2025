<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "room".
 *
 * @property int $id
 * @property string $title
 * @property int $number
 * @property int $isWater
 * @property int $isHeating
 *
 * @property IsHeating $isHeating0
 * @property IsWater $isWater0
 * @property Placement[] $placements
 */
class Room extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'room';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'number', 'isWater', 'isHeating'], 'required'],
            [['number', 'isWater', 'isHeating'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['isHeating'], 'exist', 'skipOnError' => true, 'targetClass' => IsHeating::class, 'targetAttribute' => ['isHeating' => 'id']],
            [['isWater'], 'exist', 'skipOnError' => true, 'targetClass' => IsWater::class, 'targetAttribute' => ['isWater' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'number' => 'Номер',
            'isWater' => 'Водоём',
            'isHeating' => 'Отопление',
        ];
    }

    /**
     * Gets query for [[IsHeating0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIsHeating0()
    {
        return $this->hasOne(IsHeating::class, ['id' => 'isHeating']);
    }

    /**
     * Gets query for [[IsWater0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIsWater0()
    {
        return $this->hasOne(IsWater::class, ['id' => 'isWater']);
    }

    /**
     * Gets query for [[Placements]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPlacements()
    {
        return $this->hasMany(Placement::class, ['room_id' => 'id']);
    }

}
