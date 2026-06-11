<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\JobQueue;

class QueueController extends Controller
{
    /**
     * Show all jobs in the queue.
     */
    public function actionIndex()
    {
        $model = new JobQueue();
        $jobs  = JobQueue::find()->orderBy(['priority' => SORT_DESC, 'created_at' => SORT_ASC])->all();
        return $this->render('index', compact('model', 'jobs'));
    }

    /**
     * Add a new job.
     */
    public function actionAdd()
    {
        $model = new JobQueue();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', "Job \"{$model->job_name}\" added to queue.");
        } else {
            foreach ($model->errors as $field => $errs) {
                Yii::$app->session->setFlash('error', implode(', ', $errs));
            }
        }

        return $this->redirect(['queue/index']);
    }

    /**
     * Fetch the next available job using the PostgreSQL stored procedure.
     * Returns JSON so it can be called by a worker script.
     */
    public function actionFetch()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        try {
            $job = JobQueue::fetchNextJob();
            return $job ?: ['message' => 'No pending jobs available.'];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Mark a job as completed.
     */
    public function actionComplete($id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $job = JobQueue::findOne($id);
        if (!$job) {
            return ['error' => 'Job not found.'];
        }

        $job->status = JobQueue::STATUS_COMPLETED;
        $job->save(false);
        return ['success' => true, 'job_id' => $id];
    }

    /**
     * Delete a job.
     */
    public function actionDelete($id)
    {
        $job = JobQueue::findOne($id);
        if ($job) {
            $job->delete();
            Yii::$app->session->setFlash('success', 'Job deleted.');
        }
        return $this->redirect(['queue/index']);
    }
}
