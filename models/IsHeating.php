<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "isHeating".
 *
 * @property int $id
 * @property int $title
 *
 * @property Room[] $rooms
 */
class IsHeating extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'isHeating';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['title'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
        ];
    }

    /**
     * Gets query for [[Rooms]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRooms()
    {
        return $this->hasMany(Room::class, ['isHeating' => 'id']);
    }

    public static function getTitle($id) {
        return static::findOne($id)->title;
    }

}
