<?php require APP_ROOT . '/app/Views/layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <h2>Doctor Dashboard</h2>
        <a href="<?php echo URL_ROOT; ?>/doctor/patients" class="btn btn-outline-primary">Manage Patients Database</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">All Appointments</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Patient Name</th>
                        <th>Date & Time</th>
                        <th>Notes</th>
                        <th>Status</th>
                        <th>Update Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($appointments)): ?>
                        <tr><td colspan="6" class="text-center py-4">No appointments scheduled yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($appointments as $apt): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($apt['patient_name']); ?></td>
                                <td><?php echo date('M d, Y h:i A', strtotime($apt['appointment_date'])); ?></td>
                                <td><?php echo htmlspecialchars($apt['notes'] ?: '-'); ?></td>
                                <td>
                                    <?php 
                                    $badge = 'bg-secondary';
                                    if ($apt['status'] == 'confirmed') $badge = 'bg-primary';
                                    if ($apt['status'] == 'completed') $badge = 'bg-success';
                                    if ($apt['status'] == 'cancelled') $badge = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $badge; ?>"><?php echo ucfirst($apt['status']); ?></span>
                                </td>
                                <td>
                                    <form action="<?php echo URL_ROOT; ?>/doctor/update-appointment" method="POST" class="d-flex align-items-center gap-2">
                                        <input type="hidden" name="appointment_id" value="<?php echo $apt['id']; ?>">
                                        <select name="status" class="form-select form-select-sm" style="width: auto;">
                                            <option value="pending" <?php echo $apt['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $apt['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="completed" <?php echo $apt['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                            <option value="cancelled" <?php echo $apt['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-success">Update</button>
                                    </form>
                                </td>
                                <td>
                                    <form action="<?php echo URL_ROOT; ?>/doctor/delete-appointment" method="POST" onsubmit="return confirm('Are you sure you want to delete this appointment?');">
                                        <input type="hidden" name="appointment_id" value="<?php echo $apt['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require APP_ROOT . '/app/Views/layouts/footer.php'; ?>
