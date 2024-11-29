<?php
namespace app\components;

use yii\helpers\Html;

class ZHtml extends Html
{

    public static function enumDropDownList($model, $attribute, $htmlOptions = array())
    {
        return Html::activeDropDownList($model, $attribute, self::enumItem($model, $attribute), $htmlOptions);
    }

    public static function enumItem($model, $attribute)
    {
        $attr = $attribute;

        self::getInputName($model, $attr);
        preg_match('/\((.*)\)/', $model->tableSchema->columns[$attr]->dbType, $matches);
        foreach (explode("','", $matches[1]) as $value) {
            $value = str_replace("'", '', $value);
            $values[$value] = \Yii::t('app', $value);
        }
        return $values;
    }

    public static function urlDecode($html)
    {
        $dom = new \DOMDocument();

        // Load HTML content
        $dom->loadHTML($html);

        // Get all anchor tags
        $anchors = $dom->getElementsByTagName('a');
        \Yii::debug($anchors);
        // Loop through each anchor tag
        foreach ($anchors as $anchor) {
            // Get the href attribute
            $href = $anchor->getAttribute('href');

            // Decode the URL
            $decodedHref = html_entity_decode($href, ENT_HTML5, 'UTF-8');

            // Update the href attribute with the decoded URL
            $anchor->setAttribute('href', $decodedHref);
        }

        // Get the updated HTML content
        $updatedHtml = $dom->saveHTML();

        return $updatedHtml;
    }

    public static function cleanText($text) {
        $cleanText = str_replace('%22', '', $text);
        return $cleanText;
    }

}

