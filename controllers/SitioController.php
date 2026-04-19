<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\FormularioForm;

class SitioController extends Controller
{

    public function actionInicio(){
    $model = new FormularioForm();

    if ($model->load(Yii::$app->request->post()) && $model->validate() ){
        $valorRespuesta= ("El resultado es: " . ($model->valora + $model->valorb));

        return $this->render('inicio', ['mensaje' => $valorRespuesta, 'model'=>$model]);
    }
    return $this->render('inicio', ['mensaje' => "",'model' => $model]);
    }
}






?>