<?php

namespace backend\controllers;

use Yii;
use common\models\AvisoModal;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\FileHelper;
use yii\web\Response;
use yii\web\UploadedFile;
use common\helpers\UploadUrl;

class AvisoModalController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only'  => ['upload-imagem'],
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'ativar' => ['POST'],
                    'upload-imagem' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => AvisoModal::find()->orderBy(['Id' => SORT_DESC]),
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new AvisoModal();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Aviso criado com sucesso!');
            return $this->redirect(['view', 'id' => $model->Id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Aviso atualizado com sucesso!');
            return $this->redirect(['view', 'id' => $model->Id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Aviso excluído.');
        return $this->redirect(['index']);
    }

    /**
     * Ativa um aviso específico e desativa os demais.
     */
    public function actionAtivar($id)
    {
        $model = $this->findModel($id);
        $model->Ativo = true;
        $model->save();
        Yii::$app->session->setFlash('success', "Aviso #{$id} ativado. Os demais foram desativados.");
        return $this->redirect(['index']);
    }

    /**
     * Recebe imagem enviada pelo TinyMCE e devolve {location: url}.
     */
    public function actionUploadImagem()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $file = UploadedFile::getInstanceByName('file');
        $permitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $maxBytes = 5 * 1024 * 1024;

        if ($file === null || $file->hasError) {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'Nenhuma imagem recebida.'];
        }

        $ext = strtolower($file->extension);
        $mime = FileHelper::getMimeType($file->tempName);
        if (!in_array($ext, $permitidas, true) || strpos((string) $mime, 'image/') !== 0 || $mime === 'image/svg+xml') {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'Formato inválido. Use JPG, PNG, GIF ou WEBP.'];
        }

        if ($file->size > $maxBytes) {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'Imagem maior que 5 MB.'];
        }

        $dir = Yii::getAlias('@backend/web/uploads/avisos');
        FileHelper::createDirectory($dir);
        $nome = bin2hex(random_bytes(8)) . '.' . $ext;

        if (!$file->saveAs($dir . '/' . $nome)) {
            Yii::$app->response->statusCode = 500;
            return ['error' => 'Falha ao salvar a imagem.'];
        }

        return ['location' => UploadUrl::backendWeb('uploads/avisos/' . $nome)];
    }

    protected function findModel($id)
    {
        if (($model = AvisoModal::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('O aviso não foi encontrado.');
    }
}
