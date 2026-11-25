<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo SITENAME; ?> - Register</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php require APPROOT.'/views/layout/public_head.php'; ?>
</head>
<body class="dts-auth dts-auth-register">
<a class="dts-public-skip" href="#dts-public-content">Skip to form</a>
    <main class="auth-card" id="dts-public-content">
        <div class="auth-brand">
            <img src="<?php echo URLROOT; ?>/assets/logo-nfa-da.jpg" alt="NFA Logo">
            <h1><?php echo SITENAME; ?></h1>
        </div>

        <h2 class="dts-auth-title">Create an account</h2>
        <div class="auth-help">Provide your ID number, name, department, and active email address. Your registration stays inactive until an administrator verifies the account.<?php if (!empty($data['invitation_required'])): ?> Use the employee details supplied with your invitation. Contact your system administrator if you need an invitation or assistance.<?php endif; ?></div>

        <?php if (!empty($data['message'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($data['message']); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <?php echo csrfInput(); ?>
            <?php if (!empty($data['invitation_required'])): ?>
                <div class="field">
                    <label for="invitation_code">Invitation Code</label>
                    <input id="invitation_code" type="password" name="invitation_code" maxlength="64" autocomplete="off" spellcheck="false" required>
                </div>
            <?php endif; ?>
            <div class="form-grid">
                <div class="field">
                    <label for="id_number">ID Number</label>
                    <input id="id_number" type="text" name="id_number" value="<?php echo htmlspecialchars($data['values']['id_number'] ?? ''); ?>" class="<?php echo !empty($data['errors']['id_number']) ? 'is-invalid' : ''; ?>" required>
                    <?php if (!empty($data['errors']['id_number'])): ?><div class="field-error"><?php echo htmlspecialchars($data['errors']['id_number']); ?></div><?php endif; ?>
                </div>
                <div class="field">
                    <?php
                        $selectedDepartmentId = (string) ($data['values']['department_id'] ?? '');
                        $selectedDepartmentName = '';
                        foreach (($data['departments'] ?? []) as $department) {
                            if ((string) $department['id'] === $selectedDepartmentId) {
                                $selectedDepartmentName = $department['division_name'] . ' (' . ucfirst((string) ($department['office_level'] ?? 'department')) . ')';
                                break;
                            }
                        }
                    ?>
                    <label for="department_search">Office / Department / Division</label>
                    <input id="department_id" type="hidden" name="department_id" value="<?php echo htmlspecialchars($selectedDepartmentId); ?>">
                    <input
                        id="department_search"
                        type="text"
                        list="department_options"
                        value="<?php echo htmlspecialchars($selectedDepartmentName); ?>"
                        class="<?php echo !empty($data['errors']['department_id']) ? 'is-invalid' : ''; ?>"
                        placeholder="Search office, department, or division"
                        autocomplete="off"
                        required
                    >
                    <datalist id="department_options">
                        <?php foreach (($data['departments'] ?? []) as $department): ?>
                            <?php $officeLabel = $department['division_name'] . ' (' . ucfirst((string) ($department['office_level'] ?? 'department')) . ')'; ?>
                            <option data-id="<?php echo (int) $department['id']; ?>" value="<?php echo htmlspecialchars($officeLabel); ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                    <?php if (!empty($data['errors']['department_id'])): ?><div class="field-error"><?php echo htmlspecialchars($data['errors']['department_id']); ?></div><?php endif; ?>
                </div>
                <div class="field">
                    <label for="firstname">First Name</label>
                    <input id="firstname" type="text" name="firstname" value="<?php echo htmlspecialchars($data['values']['firstname'] ?? ''); ?>" class="<?php echo !empty($data['errors']['firstname']) ? 'is-invalid' : ''; ?>" required>
                    <?php if (!empty($data['errors']['firstname'])): ?><div class="field-error"><?php echo htmlspecialchars($data['errors']['firstname']); ?></div><?php endif; ?>
                </div>
                <div class="field">
                    <label for="lastname">Last Name</label>
                    <input id="lastname" type="text" name="lastname" value="<?php echo htmlspecialchars($data['values']['lastname'] ?? ''); ?>" class="<?php echo !empty($data['errors']['lastname']) ? 'is-invalid' : ''; ?>" required>
                    <?php if (!empty($data['errors']['lastname'])): ?><div class="field-error"><?php echo htmlspecialchars($data['errors']['lastname']); ?></div><?php endif; ?>
                </div>
                <div class="field">
                    <label for="email">Email Address</label>
                    <input id="email" type="email" name="email" value="<?php echo htmlspecialchars($data['values']['email'] ?? ''); ?>" class="<?php echo !empty($data['errors']['email']) ? 'is-invalid' : ''; ?>" required>
                    <?php if (!empty($data['errors']['email'])): ?><div class="field-error"><?php echo htmlspecialchars($data['errors']['email']); ?></div><?php endif; ?>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" minlength="<?php echo PASSWORD_MIN_LENGTH; ?>" autocomplete="new-password" class="<?php echo !empty($data['errors']['password']) ? 'is-invalid' : ''; ?>" required>
                    <?php if (!empty($data['errors']['password'])): ?><div class="field-error"><?php echo htmlspecialchars($data['errors']['password']); ?></div><?php endif; ?>
                </div>
                <div class="field" style="grid-column: 1 / -1;">
                    <label for="confirm_password">Confirm Password</label>
                    <input id="confirm_password" type="password" name="confirm_password" class="<?php echo !empty($data['errors']['confirm_password']) ? 'is-invalid' : ''; ?>" required>
                    <?php if (!empty($data['errors']['confirm_password'])): ?><div class="field-error"><?php echo htmlspecialchars($data['errors']['confirm_password']); ?></div><?php endif; ?>
                </div>
            </div>
            <button type="submit" class="btn-primary">Submit Registration</button>
        </form>

        <div class="auth-link">
            <a href="<?php echo URLROOT; ?>/auth/login">Back to Login</a>
        </div>
    </main>
    <script>
        (function () {
            const search = document.getElementById('department_search');
            const departmentId = document.getElementById('department_id');
            const options = Array.from(document.querySelectorAll('#department_options option'));
            const departments = options.map((option) => ({
                id: option.dataset.id,
                name: option.value
            }));

            function syncDepartmentId() {
                const selected = departments.find((department) => department.name === search.value.trim());
                departmentId.value = selected ? selected.id : '';
                search.setCustomValidity(selected || !search.value.trim() ? '' : 'Select a valid office, department, or division from the list.');
            }

            search.addEventListener('input', syncDepartmentId);
            search.form.addEventListener('submit', function (event) {
                syncDepartmentId();
                if (!departmentId.value) {
                    event.preventDefault();
                    search.reportValidity();
                }
            });
        })();
    </script>
</body>
</html>
