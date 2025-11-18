<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "placement".
 *
 * @property int $id
 * @property int $count_animal
 * @property int $type_animal_id
 * @property int $room_id
 *
 * @property Room $room
 * @property TypeAnimal $typeAnimal
 */
class Placement extends \yii\db\ActiveRecord
{

    public $food_per_day;
    public $family;
    public $title2;
    public $title3;
    public $title4;
    public $room2;
    public $t1;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'placement';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['count_animal', 'type_animal_id', 'room_id'], 'required'],
            [['count_animal', 'type_animal_id', 'room_id'], 'integer'],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => Room::class, 'targetAttribute' => ['room_id' => 'id']],
            [['type_animal_id'], 'exist', 'skipOnError' => true, 'targetClass' => TypeAnimal::class, 'targetAttribute' => ['type_animal_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'count_animal' => 'Количество животных',
            'type_animal_id' => 'Вид животного',
            'room_id' => 'Вид помещения',
            'family' => 'Название семейсва',
            'food_per_day' => 'Еды в день',
            'title2' => 'Название животного',
            'title3' => 'Название первого животного',
            'title4' => 'Название второго животного',
            'room2' => 'Название помещения',
            'count_animal' => 'Количество животных',
            't1' => 'Название помещения',
        ];
    }

    /**
     * Gets query for [[Room]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRoom()
    {
        return $this->hasOne(Room::class, ['id' => 'room_id']);
    }

    /**
     * Gets query for [[TypeAnimal]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTypeAnimal()
    {
        return $this->hasOne(TypeAnimal::class, ['id' => 'type_animal_id']);
    }

}
