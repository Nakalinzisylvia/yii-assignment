<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\UrlShortener;

class UrlShortenerController extends Controller
{
    /**
     * Show the URL shortener form and list of all shortened URLs.
     */
    public function actionIndex()
    {
        $model = new UrlShortener();
        $urls  = UrlShortener::find()->orderBy(['created_at' => SORT_DESC])->all();
        return $this->render('index', compact('model', 'urls'));
    }

    /**
     * Shorten a URL via POST.
     */
    public function actionShorten()
    {
        $model = new UrlShortener();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash(
                'success',
                'Short URL created: ' . Yii::$app->request->hostInfo . '/' . $model->short_code
            );
        } else {
            Yii::$app->session->setFlash('error', 'Could not shorten URL. Please check it and try again.');
        }

        return $this->redirect(['url-shortener/index']);
    }

    /**
     * Expand a short code via AJAX or GET — returns JSON.
     */
    public function actionExpand()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $code  = Yii::$app->request->get('code');
        $entry = UrlShortener::findByCode($code);

        if (!$entry) {
            return ['error' => 'Short code not found.'];
        }

        return [
            'short_code'   => $entry->short_code,
            'original_url' => $entry->original_url,
            'visit_count'  => $entry->visit_count,
        ];
    }

    /**
     * Redirect a short code to its original URL.
     */
    public function actionRedirect($code)
    {
        $entry = UrlShortener::findByCode($code);

        if (!$entry) {
            throw new NotFoundHttpException('The short URL does not exist.');
        }

        $entry->incrementVisit();
        return $this->redirect($entry->original_url);
    }

    /**
     * Delete a URL entry.
     */
    public function actionDelete($id)
    {
        $entry = UrlShortener::findOne($id);
        if ($entry) {
            $entry->delete();
            Yii::$app->session->setFlash('success', 'URL deleted.');
        }
        return $this->redirect(['url-shortener/index']);
    }
}
