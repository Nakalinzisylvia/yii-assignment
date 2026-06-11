<?php
use yii\helpers\Html;
use app\models\JobQueue;
use yii\bootstrap5\ActiveForm;

$this->title = 'Job Queue';

$statusColor = [
    'pending'    => 'warning',
    'processing' => 'info',
    'completed'  => 'success',
];
?>

<div class="row g-4">
    <!-- Add Job Form -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Add New Job</h5>
            </div>
            <div class="card-body">
                <?php $form = ActiveForm::begin(['action' => '/queue/add', 'method' => 'post']) ?>
                <div class="row g-3">
                    <div class="col-md-5">
                        <?= $form->field($model, 'job_name')->textInput([
                            'placeholder' => 'e.g. send_email, process_image',
                            'class'       => 'form-control',
                        ])->label('Job Name') ?>
                    </div>
                    <div class="col-md-2">
                        <?= $form->field($model, 'priority')->dropDownList(
                            array_combine(range(1,10), array_map(fn($n) => "Priority $n", range(1,10))),
                            ['class' => 'form-select', 'prompt' => '-- Priority --']
                        ) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($model, 'payload')->textInput([
                            'placeholder' => '{"key":"value"}',
                            'class'       => 'form-control',
                        ])->label('Payload (JSON, optional)') ?>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="d-grid w-100">
                            <?= Html::submitButton('<i class="bi bi-plus me-1"></i>Add Job', [
                                'class' => 'btn btn-warning',
                            ]) ?>
                        </div>
                    </div>
                </div>
                <?php ActiveForm::end() ?>
            </div>
        </div>
    </div>

    <!-- Fetch Next Job -->
    <div class="col-md-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-play-circle me-2"></i>Worker: Fetch Next Job</h6>
            </div>
            <div class="card-body">
                <p class="text-muted small">Calls the <code>fetch_next_job()</code> PostgreSQL stored procedure using <code>SELECT ... FOR UPDATE SKIP LOCKED</code> to safely lock and return the next highest-priority pending job.</p>
                <button class="btn btn-outline-primary" onclick="fetchNextJob()">
                    <i class="bi bi-arrow-right-circle me-1"></i>Fetch Next Job
                </button>
                <div id="fetch-result" class="mt-3"></div>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="col-md-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Queue Statistics</h6>
            </div>
            <div class="card-body d-flex align-items-center gap-4 flex-wrap">
                <?php
                $counts = ['pending' => 0, 'processing' => 0, 'completed' => 0];
                foreach ($jobs as $j) { $counts[$j->status]++; }
                ?>
                <?php foreach ($counts as $status => $count): ?>
                <div class="text-center">
                    <div class="display-6 fw-bold text-<?= $statusColor[$status] ?>"><?= $count ?></div>
                    <div class="text-muted small text-capitalize"><?= $status ?></div>
                </div>
                <?php endforeach; ?>
                <div class="text-center">
                    <div class="display-6 fw-bold"><?= count($jobs) ?></div>
                    <div class="text-muted small">Total</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jobs Table -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-table me-2"></i>All Jobs (sorted by priority desc)</h6>
                <span class="badge bg-warning text-dark"><?= count($jobs) ?> jobs</span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($jobs)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-inbox display-4 d-block mb-2"></i>
                    Queue is empty. Add a job above!
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Job Name</th>
                                <th>Payload</th>
                                <th class="text-center">Priority</th>
                                <th class="text-center">Status</th>
                                <th>Created</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($jobs as $job): ?>
                        <tr id="job-row-<?= $job->id ?>">
                            <td class="text-muted small"><?= $job->id ?></td>
                            <td><strong><?= Html::encode($job->job_name) ?></strong></td>
                            <td class="text-muted small font-monospace"><?= Html::encode($job->payload ?: '—') ?></td>
                            <td class="text-center">
                                <span class="badge bg-secondary"><?= $job->priority ?></span>
                            </td>
                            <td class="text-center" id="status-<?= $job->id ?>">
                                <span class="badge bg-<?= $statusColor[$job->status] ?>">
                                    <?= $job->status ?>
                                </span>
                            </td>
                            <td class="text-muted small"><?= $job->created_at ?></td>
                            <td class="text-center">
                                <?php if ($job->status !== JobQueue::STATUS_COMPLETED): ?>
                                <button class="btn btn-sm btn-outline-success me-1"
                                        onclick="completeJob(<?= $job->id ?>)"
                                        title="Mark completed">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                                <?php endif; ?>
                                <?= Html::a('<i class="bi bi-trash"></i>', ['/queue/delete', 'id' => $job->id], [
                                    'class'        => 'btn btn-sm btn-outline-danger',
                                    'data-confirm' => 'Delete this job?',
                                    'data-method'  => 'post',
                                ]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Concurrency Strategy Note -->
    <div class="col-12">
        <div class="card border-info border-0 bg-light">
            <div class="card-body">
                <h6 class="text-info"><i class="bi bi-info-circle me-2"></i>High-Concurrency Strategy</h6>
                <p class="mb-0 text-muted small">
                    The <code>fetch_next_job()</code> stored procedure uses <strong>SELECT ... FOR UPDATE SKIP LOCKED</strong>,
                    which means multiple worker processes can call it simultaneously — each will get a different job without
                    any one blocking another. Jobs remain in <em>processing</em> state until explicitly marked completed or
                    re-queued. For further scale, partitioning the <code>job_queue</code> table by <code>status</code> or
                    using a dedicated queue service (e.g. <strong>pg_boss</strong>) is recommended.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
async function fetchNextJob() {
    const res  = await fetch('/queue/fetch');
    const data = await res.json();
    const el   = document.getElementById('fetch-result');

    if (data.message) {
        el.innerHTML = `<div class="alert alert-info">${data.message}</div>`;
    } else if (data.error) {
        el.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
    } else {
        el.innerHTML = `
            <div class="alert alert-success">
                <strong>Job #${data.id} locked:</strong> ${data.job_name}<br>
                <small>Priority: ${data.priority} | Status: ${data.status}</small>
            </div>`;
        // Update status badge in table
        const badge = document.getElementById('status-' + data.id);
        if (badge) badge.innerHTML = '<span class="badge bg-info">processing</span>';
    }
}

async function completeJob(id) {
    const res  = await fetch('/queue/complete/' + id);
    const data = await res.json();
    if (data.success) {
        const badge = document.getElementById('status-' + id);
        if (badge) badge.innerHTML = '<span class="badge bg-success">completed</span>';
    }
}
</script>
