<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "type_animal".
 *
 * @property int $id
 * @property int $food_per_day
 * @property string $title
 * @property string $family
 * @property string $consituent
 *
 * @property Placement[] $placements
 */
class TypeAnimal extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'type_animal';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['food_per_day', 'title', 'family', 'consituent'], 'required'],
            [['food_per_day'], 'integer'],
            [['title', 'consituent'], 'string', 'max' => 255],
            [['family'], 'string', 'max' => 2552],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'food_per_day' => 'Требуется еды в день',
            'title' => 'Название',
            'family' => 'Семейство',
            'consituent' => 'Континент',
        ];
    }

    /**
     * Gets query for [[Placements]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPlacements()
    {
        return $this->hasMany(Placement::class, ['type_animal_id' => 'id']);
    }

}
