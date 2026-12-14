<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Question extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%questions}}';
    }

    public function rules()
    {
        return [
            [['user_id', 'category_id', 'question_text'], 'required'],
            [['user_id', 'category_id'], 'integer'],
            [['question_text'], 'string'],
            [['created_at', 'updated_at'], 'integer'],
            [['meeting_date'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Автор',
            'category_id' => 'Категория',
            'question_text' => 'Текст вопроса',
            'meeting_date' => 'Дата планёрки',
            'created_at' => 'Создано',
            'updated_at' => 'Обновлено',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    // Связь с категорией
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }


    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->created_at = time();
            }
            $this->updated_at = time();
            return true;
        }
        return false;
    }
}