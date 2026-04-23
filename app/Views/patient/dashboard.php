<?php require APP_ROOT . '/app/Views/layouts/header.php'; ?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">My Profile</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo URL_ROOT; ?>/patient/dashboard" method="POST">
                    <input type="hidden" name="update_profile" value="1">
                    <div class="mb-3">
                        <label>Name (Read-only)</label>
                        <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($profile['name']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label>Email (Read-only)</label>
                        <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($profile['email']); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($profile['phone'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label>Medical History</label>
                        <textarea name="medical_history" class="form-control" rows="4"><?php echo htmlspecialchars($profile['medical_history'] ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Profile</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Book Appointment</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo URL_ROOT; ?>/patient/book" method="POST" class="row align-items-end">
                    <div class="col-md-4 mb-3">
                        <label>Select Doctor</label>
                        <select name="doctor_id" class="form-select" required>
                            <option value="">Choose...</option>
                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?php echo $doctor['id']; ?>">Dr. <?php echo htmlspecialchars($doctor['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Date & Time</label>
                        <input type="datetime-local" name="appointment_date" class="form-control" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Notes (Optional)</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success">Book Now</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">My Appointments</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($appointments)): ?>
                                <tr><td colspan="4" class="text-center py-3">No appointments found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($appointments as $apt): ?>
                                    <tr>
                                        <td>Dr. <?php echo htmlspecialchars($apt['doctor_name']); ?></td>
                                        <td><?php echo date('M d, Y h:i A', strtotime($apt['appointment_date'])); ?></td>
                                        <td>
                                            <?php 
                                            $badgeClass = 'bg-secondary';
                                            if ($apt['status'] == 'confirmed') $badgeClass = 'bg-success';
                                            if ($apt['status'] == 'cancelled') $badgeClass = 'bg-danger';
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($apt['status']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($apt['status'] === 'pending' || $apt['status'] === 'confirmed'): ?>
                                                <form action="<?php echo URL_ROOT; ?>/patient/cancel" method="POST" class="d-inline">
                                                    <input type="hidden" name="appointment_id" value="<?php echo $apt['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require APP_ROOT . '/app/Views/layouts/footer.php'; ?>
