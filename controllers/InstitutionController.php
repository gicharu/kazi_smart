<?php

namespace app\controllers;

use app\models\Institution;

class InstitutionController extends BaseController
{

    public function actionList($q = null, $id = null)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = ['results' => ['id' => '', 'text' => '']];
        if (!is_null($q)) {
            $rsInstitution = Institution::find()
                ->select('id, name AS text')
                ->where(['like', 'name', $q])
                ->asArray()
                ->limit(20)
                ->all();
            $out['results'] = array_values($rsInstitution);
        } elseif ($id > 0) {
            $out['results'] = [['id' => $id, 'text' => Institution::findOne($id)->name]];
        }
        return $out;
    }


}