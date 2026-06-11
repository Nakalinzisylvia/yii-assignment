<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap5\ActiveForm;

$this->title = 'URL Shortener';
$baseUrl = Yii::$app->request->hostInfo;
?>

<div class="row g-4">
    <!-- Shorten Form -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-scissors me-2"></i>Shorten a URL</h5>
            </div>
            <div class="card-body">
                <?php $form = ActiveForm::begin(['action' => '/url-shortener/shorten', 'method' => 'post']) ?>
                <div class="row g-2 align-items-end">
                    <div class="col-md-8">
                        <?= $form->field($model, 'original_url', ['template' => '{label}{input}{error}'])
                            ->textInput([
                                'placeholder' => 'https://example.com/your-very-long-url-here',
                                'class' => 'form-control form-control-lg',
                            ])->label('<i class="bi bi-link me-1"></i>Long URL', ['encode' => false]) ?>
                    </div>
                    <div class="col-md-4 d-grid">
                        <?= Html::submitButton('<i class="bi bi-scissors me-1"></i>Shorten', [
                            'class' => 'btn btn-success btn-lg',
                        ]) ?>
                    </div>
                </div>
                <?php ActiveForm::end() ?>
            </div>
        </div>
    </div>

    <!-- Expand Tool -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-search me-2"></i>Expand a Short Code</h6>
            </div>
            <div class="card-body">
                <div class="input-group">
                    <input type="text" id="expand-code" class="form-control" placeholder="e.g. aB3xYz">
                    <button class="btn btn-outline-secondary" onclick="expandUrl()">
                        <i class="bi bi-arrow-right"></i> Expand
                    </button>
                </div>
                <div id="expand-result" class="mt-3"></div>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Quick Stats</h6>
            </div>
            <div class="card-body d-flex align-items-center gap-4">
                <div class="text-center">
                    <div class="display-6 fw-bold text-success"><?= count($urls) ?></div>
                    <div class="text-muted small">Total URLs</div>
                </div>
                <div class="text-center">
                    <div class="display-6 fw-bold text-primary"><?= array_sum(array_column(array_map(fn($u) => ['v' => $u->visit_count], $urls), 'v')) ?></div>
                    <div class="text-muted small">Total Visits</div>
                </div>
            </div>
        </div>
    </div>

    <!-- URL Table -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-table me-2"></i>All Shortened URLs</h6>
                <span class="badge bg-success"><?= count($urls) ?> URLs</span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($urls)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-link-45deg display-4 d-block mb-2"></i>
                    No URLs shortened yet. Add one above!
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Short URL</th>
                                <th>Original URL</th>
                                <th class="text-center">Visits</th>
                                <th>Created</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($urls as $url): ?>
                        <tr>
                            <td>
                                <a href="<?= Html::encode($baseUrl . '/' . $url->short_code) ?>" target="_blank" class="text-success fw-semibold">
                                    <?= Html::encode($url->short_code) ?>
                                </a>
                                <button class="btn btn-sm btn-link p-0 ms-1"
                                        onclick="copyToClipboard('<?= Html::encode($baseUrl . '/' . $url->short_code) ?>')"
                                        title="Copy">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </td>
                            <td class="text-truncate" style="max-width:250px;">
                                <a href="<?= Html::encode($url->original_url) ?>" target="_blank" title="<?= Html::encode($url->original_url) ?>">
                                    <?= Html::encode($url->original_url) ?>
                                </a>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary"><?= $url->visit_count ?></span>
                            </td>
                            <td class="text-muted small"><?= $url->created_at ?></td>
                            <td class="text-center">
                                <?= Html::a('<i class="bi bi-trash"></i>', ['/url-shortener/delete', 'id' => $url->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data-confirm' => 'Delete this URL?',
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
</div>

<script>
async function expandUrl() {
    const code = document.getElementById('expand-code').value.trim();
    if (!code) return;

    const res  = await fetch('/url-shortener/expand?code=' + encodeURIComponent(code));
    const data = await res.json();
    const el   = document.getElementById('expand-result');

    if (data.error) {
        el.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
    } else {
        el.innerHTML = `
            <div class="alert alert-success">
                <strong>Original URL:</strong><br>
                <a href="${data.original_url}" target="_blank">${data.original_url}</a><br>
                <small class="text-muted">Visited ${data.visit_count} time(s)</small>
            </div>`;
    }
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        const toast = document.createElement('div');
        toast.className = 'position-fixed bottom-0 end-0 m-3 alert alert-success py-2 px-3';
        toast.textContent = 'Copied!';
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2000);
    });
}
</script>
