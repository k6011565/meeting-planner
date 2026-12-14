<?php

namespace app\controllers;

use Yii;
use app\models\Question;
use app\models\Category;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class QuestionsController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [

                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'actions' => ['index', 'create', 'update', 'delete'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $categoryId = Yii::$app->request->get('category_id');
        $userId = Yii::$app->request->get('user_id');
        $meetingDate = Yii::$app->request->get('meeting_date');

        $query = Question::find()->orderBy(['created_at' => SORT_DESC]);
        $query->andWhere(['>=', 'meeting_date', date('Y-m-d')]);

        if (!empty($categoryId)) {
            $query->andWhere(['category_id' => $categoryId]);
        }

        if (!empty($userId)) {
            $query->andWhere(['user_id' => $userId]);
        }

        if (!empty($meetingDate)) {
            $query->andWhere(['meeting_date' => $meetingDate]);
        }

        $questions = $query->all();

        $categories = Category::find()->all();
        $users = \app\models\User::find()->all();

        return $this->render('index', [
            'questions' => $questions,
            'categories' => $categories,
            'users' => $users,
            'selectedCategoryId' => $categoryId,
            'selectedUserId' => $userId,
            'selectedMeetingDate' => $meetingDate,
        ]);
    }


    public function actionCreate()
    {
        $model = new Question();
        $categories = Category::find()->all();

        if ($model->load(Yii::$app->request->post())) {
            $model->user_id = Yii::$app->user->id;
            if (empty($model->meeting_date)) {
                $model->meeting_date = date('Y-m-d');
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Вопрос успешно добавлен!');
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'categories' => $categories,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $originalUserId = $model->user_id;
        if (!empty($model->meeting_date) && $model->meeting_date < date('Y-m-d')) {
            throw new \yii\web\ForbiddenHttpException('Нельзя изменять или удалять вопросы прошедшей планёрки.');
        }
        $categories = Category::find()->all();


        if (Yii::$app->user->identity->role !== 'admin' && $model->user_id !== Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('Вы можете редактировать только свои вопросы.');
        }

        if ($model->load(Yii::$app->request->post())) {
            $model->user_id = $originalUserId;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Вопрос обновлен!');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'categories' => $categories,
        ]);
    }


    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if (!empty($model->meeting_date) && $model->meeting_date < date('Y-m-d')) {
            throw new \yii\web\ForbiddenHttpException('Нельзя изменять или удалять вопросы прошедшей планёрки.');
        }

        if (Yii::$app->user->identity->role !== 'admin' && $model->user_id !== Yii::$app->user->id) {
            throw new \yii\web\ForbiddenHttpException('Вы можете удалять только свои вопросы.');
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Вопрос удален!');
        return $this->redirect(['index']);
    }


    protected function findModel($id)
    {
        if (($model = Question::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Вопрос не найден.');
    }
}