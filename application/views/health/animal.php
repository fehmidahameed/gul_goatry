<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Health Records for <?= $animal->name ?? $animal->tag_number ?></h4>
                <p class="card-description">All health records for this animal</p>
                
                <div class="alert alert-info">
                    <strong><?= $animal->tag_number ?></strong> - <?= $animal->name ?? 'Unnamed' ?> 
                    (<?= ucfirst($animal->type) ?>, <?= ucfirst($animal->gender) ?>)
                    <br>
                    Current Health Status: 
                    <span class="badge badge-<?= match($animal->health_status) {
                        'healthy' => 'success',
                        'sick' => 'danger',
                        'treatment' => 'warning',
                        'quarantine' => 'secondary',
                        default => 'secondary'
                    } ?>">
                        <?= ucfirst($animal->health_status) ?>
                    </span>
                </div>
                
                <div class="table-responsive mt-3">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Condition</th>
                                <th>Vet</th>
                                <th>Cost</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($records)): ?>
                                <?php foreach($records as $record): ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($record->record_date)) ?></td>
                                        <td><?= $record->condition ?></td>
                                        <td><?= $record->vet_name ?? '-' ?></td>
                                        <td><?= $record->cost ? 'PKR ' . number_format($record->cost, 2) : '-' ?></td>
                                        <td>
                                            <?php if($record->recovered == 1): ?>
                                                <span class="badge badge-success">Recovered</span>
                                            <?php else: ?>
                                                <span class="badge badge-warning">Treatment</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('index.php/health/edit/'.$record->id) ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('index.php/health/delete/'.$record->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            <?php if($record->recovered == 0): ?>
                                                <a href="<?= base_url('index.php/health/mark_recovered/'.$record->id) ?>" class="btn btn-sm btn-success">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-notes-medical fa-3x text-muted"></i>
                                        <p class="text-muted mt-2">No health records for this animal</p>
                                        <a href="<?= base_url('index.php/health/add') ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Add Record
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>