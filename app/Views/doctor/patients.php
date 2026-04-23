<?php require APP_ROOT . '/app/Views/layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center">
        <h2>Patients Database</h2>
        <a href="<?php echo URL_ROOT; ?>/doctor/dashboard" class="btn btn-outline-secondary">Back to Appointments</a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Patient Directory</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Medical History</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($patients)): ?>
                    <tr><td colspan="5" class="text-center py-4">No patients registered.</td></tr>
                <?php else: ?>
                    <?php foreach ($patients as $patient): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($patient['name']); ?></td>
                            <td><?php echo htmlspecialchars($patient['email']); ?></td>
                            <td><?php echo htmlspecialchars($patient['phone'] ?: '-'); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($patient['medical_history'] ?: '-')); ?></td>
                            <td>
                                <form action="<?php echo URL_ROOT; ?>/doctor/patients/delete" method="POST" onsubmit="return confirm('Are you sure? This will delete the patient and all their appointments.');">
                                    <input type="hidden" name="patient_id" value="<?php echo $patient['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete Patient</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APP_ROOT . '/app/Views/layouts/footer.php'; ?>
