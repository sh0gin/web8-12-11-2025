<?php

namespace app\controllers;

use app\models\Placement;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\User;
use yii\data\ActiveDataProvider;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {

            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionRegister()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new User();
        if ($model->load(Yii::$app->request->post())) {
            if ($model->validate()) {
                $model->password = Yii::$app->security->generatePasswordHash($model->password);
                $model->save(false);
                return $this->goBack();
            }
        }

        $model->password = '';
        return $this->render('register', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        $user = User::findOne(Yii::$app->user->identity->id);
        $user->authKey = null;
        $user->save(false);
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
    public function actionQuery()
    {
        return $this->render('query');
    }



    public function actionFirst()
    {
        $query = Placement::find()
            ->select(['room.title as family', 'sum(food_per_day * count_animal) as food_per_day'])
            ->innerJoin('type_animal', 'type_animal_id = type_animal.id')
            ->innerJoin('room', 'room_id = room.id')
            ->groupBy('room.title')
            ->where(['room.title' => 'приматы']);

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('first', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionExportFirst()
    {
        $query = Placement::find()
            ->select(['room.title as family', 'sum(food_per_day * count_animal) as food_per_day'])
            ->innerJoin('type_animal', 'type_animal_id = type_animal.id')
            ->innerJoin('room', 'room_id = room.id')
            ->groupBy('room.title')
            ->where(['room.title' => 'приматы']);

        $query = $query->asArray()->all();

        $str = 'Помещение;Еды в день;' . "\r\n";

        foreach ($query as $elem) {
            $str .= $elem['family'] . ';'
                . $elem['food_per_day'] . "\r\n";
        }

        $query = iconv('UTF-8', 'windows-1251', $str);
        Yii::$app->response->sendContentAsFile($query, 'экспорт.csv')->send();
    }

    public function actionSecond()
    {
        $query = Placement::find()
            ->select(['type_animal.title as title2', 'type_animal.family as family','room.title as room2', 'count_animal'])
            ->innerJoin('type_animal', 'type_animal_id = type_animal.id')
            ->innerJoin('room', 'room_id = room.id')
            ->where(['room.title' => 'приматы', 'isWater' => 1]);
        // var_dump($query->createCommand()->getSql()); die;
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('second', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionExportSecond()
    {
        $query = Placement::find()
            ->select(['type_animal.title as title2', 'type_animal.family as family','room.title as room2', 'count_animal'])
            ->innerJoin('type_animal', 'type_animal_id = type_animal.id')
            ->innerJoin('room', 'room_id = room.id')
            ->where(['room.title' => 'приматы', 'isWater' => 1]);

        $query = $query->asArray()->all();

        $str = 'Название животного;Название семейсва;	Название помещения;Количество животных;' . "\r\n";

        foreach ($query as $elem) {
            $str .= 
                $elem['title2'] . ';'
                . $elem['family'] . ';'
                . $elem['room2'] . ';'
                . $elem['count_animal'] . "\r\n";
        }

        $query = iconv('UTF-8', 'windows-1251', $str);
        Yii::$app->response->sendContentAsFile($query, 'экспорт.csv')->send();
    }

    public function actionThird()
    {
        $query = Placement::find()
            ->select(['type_animal.family as family', 'sum(count_animal) as count_animal'])
            ->innerJoin('type_animal', 'type_animal_id = type_animal.id')
            ->innerJoin('room', 'room_id = room.id')
            ->groupBy('type_animal.family')
            ->where(['type_animal.family' => 'псовые']);
        // var_dump($query->createCommand()->getSql()); die;
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('third', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionExportThird()
    {
        $query = Placement::find()
            ->select(['type_animal.family as family', 'sum(count_animal) as count_animal'])
            ->innerJoin('type_animal', 'type_animal_id = type_animal.id')
            ->innerJoin('room', 'room_id = room.id')
            ->groupBy('type_animal.family')
            ->where(['type_animal.family' => 'псовые']);

        $query = $query->asArray()->all();

        $str = 'Название семейства;Количество животных;' . "\r\n";

        foreach ($query as $elem) {
            $str .= 
                $elem['family'] . ';'
                . $elem['count_animal'] . "\r\n";
        }

        $query = iconv('UTF-8', 'windows-1251', $str);
        Yii::$app->response->sendContentAsFile($query, 'экспорт.csv')->send();
    }

    public function actionFourth()
    {
        $query = Placement::find()
            ->select(['room.title as t1' , 'type_animal.title as title3', 'a2.title as title4'])
            ->innerJoin('placement as p', 'p.room_id = placement.room_id AND p.id < placement.id')
            ->innerJoin('type_animal', 'placement.type_animal_id = type_animal.id')
            ->innerJoin('type_animal as a2', 'p.type_animal_id = a2.id ')
            ->innerJoin('room', 'placement.room_id = room.id');
        // var_dump($query->createCommand()->getSql()); die;
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('fourth', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionExportFourth()
    {
        $query = Placement::find()
            ->select(['room.title as t1' , 'type_animal.title as title3', 'a2.title as title4'])
            ->innerJoin('placement as p', 'p.room_id = placement.room_id AND p.id < placement.id')
            ->innerJoin('type_animal', 'placement.type_animal_id = type_animal.id')
            ->innerJoin('type_animal as a2', 'p.type_animal_id = a2.id ')
            ->innerJoin('room', 'placement.room_id = room.id');

        $query = $query->asArray()->all();

        $str = 'Название помещения;Названия первого животного;Название второго животного' . "\r\n";

        foreach ($query as $elem) {
            $str .= 
                $elem['t1'] . ';'
                 . $elem['title3'] . ';'
                . $elem['title4'] . "\r\n";
        }

        $query = iconv('UTF-8', 'windows-1251', $str);
        Yii::$app->response->sendContentAsFile($query, 'экспорт.csv')->send();
    }
}
