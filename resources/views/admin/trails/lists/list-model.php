<?php

declare(strict_types=1);

/** @var \ByTIC\Audit\Models\AuditTrails\AuditTrail[] $trails */

use Symfony\Component\VarDumper\Cloner\VarCloner;
use Symfony\Component\VarDumper\Dumper\HtmlDumper;

/** @var \ByTIC\Audit\Models\AuditTrails\AuditTrail
 * $trails
 */
if (count($trails) < 1) {
    $trails_repository = \ByTIC\Audit\Utility\AuditModels::trails();
    echo $this->Messages()->info($trails_repository->getMessage('dnx'));
    return;
}

$cloner = new VarCloner();
$dumper = new HtmlDumper();
$dumper->setTheme('light');
?>
<div class="table-responsive">
<table class="table table-striped table-bordered">
    <thead>
    <tr>
        <th scope="col">
            <?= translator()->trans('event'); ?>
        </th>
        <th scope="col">
            <?= translator()->trans('user'); ?> //
            <?= translator()->trans('created'); ?>
        </th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($trails as $item) { ?>
        <?php
        $user = $item->getUser();
        $meta = $item->metadata->toArray();
        ?>
        <tr>
            <td>
                <?= $item->getEvent()->getFormattedMessage(); ?>
                <?php if ($meta !== []) { ?>
                <details class="border-top mt-3">
                    <summary><?= translator()->trans('details'); ?></summary>
                    <div>
                        <?= $dumper->dump($cloner->cloneVar($meta), true); ?>
                    </div>
                </details>
                <?php } ?>
            </td>
            <td>
                <div>
                    <span class="badge bg-primary text-white">
                        <?= $user ? htmlspecialchars((string) $user->getName(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '--'; ?>
                    </span>
                </div>
                <small class="d-block">
                    <?= $item->performed_at->toDayDateTimeString(); ?>
                </small>
                <small class="d-block">
                    <?= $item->created_at->toDayDateTimeString(); ?>
                </small>
            </td>
        </tr>
        <?php
    } ?>
    </tbody>
</table>
</div>