<?php 
namespace app\controllers;
use app\models\SkillsTags;
use yii\db\Query;

class SkillsController extends BaseController {

    public function actionSkillsList($q = null, $id = null) {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = ['results' => ['id' => '', 'text' => '']];
        if (!is_null($q)) {
            $query = new Query();
            $query->select('id, name AS text')
                ->from('skills_tags')
                ->where(['like', 'name', $q])
                ->limit(20);
            $command = $query->createCommand();
            $data = $command->queryAll();
            $out['results'] = array_values($data);
        }
        elseif ($id > 0) {
            $out['results'] = [['id' => $id, 'text' => SkillsTags::findOne($id)->name]];
        }
        return $out;
    }
}