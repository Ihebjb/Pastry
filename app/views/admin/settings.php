<h1 class="h3 mb-3">Settings</h1>

<!-- Email Configuration Section -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Email Configuration</h5>
    </div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">SMTP Host</label>
                <input type="text" name="mail_host" class="form-control" value="<?= htmlspecialchars(MAIL_HOST ?? '') ?>" placeholder="smtp.gmail.com">
            </div>
            <div class="col-md-6">
                <label class="form-label">SMTP Port</label>
                <input type="number" name="mail_port" class="form-control" value="<?= htmlspecialchars(MAIL_PORT ?? '') ?>" placeholder="587">
            </div>
            <div class="col-md-6">
                <label class="form-label">SMTP Username</label>
                <input type="email" name="mail_username" class="form-control" value="<?= htmlspecialchars(MAIL_USERNAME ?? '') ?>" placeholder="your-email@gmail.com">
            </div>
            <div class="col-md-6">
                <label class="form-label">SMTP Password</label>
                <input type="password" name="mail_password" class="form-control" value="<?= htmlspecialchars(MAIL_PASSWORD ?? '') ?>" placeholder="App password or email password">
            </div>
            <div class="col-md-6">
                <label class="form-label">Encryption</label>
                <select name="mail_encryption" class="form-control">
                    <option value="tls" <?= (MAIL_ENCRYPTION ?? '') === 'tls' ? 'selected' : '' ?>>TLS</option>
                    <option value="ssl" <?= (MAIL_ENCRYPTION ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">From Email Address</label>
                <input type="email" name="mail_from_address" class="form-control" value="<?= htmlspecialchars(MAIL_FROM_ADDRESS ?? '') ?>" placeholder="noreply@pastryshop.com">
            </div>
            <div class="col-12">
                <button type="submit" name="save_email_config" class="btn btn-primary">Save Email Configuration</button>
                <button type="button" id="testEmailBtn" class="btn btn-info ms-2">Test Email Configuration</button>
            </div>
        </form>
        
        <!-- Email Test Results -->
        <div id="emailTestResults" class="mt-3" style="display: none;">
            <div class="alert" id="emailTestAlert">
                <span id="emailTestMessage"></span>
            </div>
        </div>
    </div>
</div>

<!-- General Settings Section -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">General Settings</h5>
    </div>
    <div class="card-body">
        <form method="post" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Store Name</label>
                <input type="text" name="store_name" class="form-control" placeholder="Pastry Shop">
            </div>
            <div class="col-md-6">
                <label class="form-label">Contact Email</label>
                <input type="email" name="contact_email" class="form-control" placeholder="contact@pastryshop.com">
            </div>
            <div class="col-12">
                <button type="submit" name="save_general_settings" class="btn btn-primary">Save General Settings</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('testEmailBtn').addEventListener('click', function() {
    this.disabled = true;
    this.textContent = 'Testing...';
    
    fetch('/admin/test-email', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        const resultsDiv = document.getElementById('emailTestResults');
        const alertDiv = document.getElementById('emailTestAlert');
        const messageSpan = document.getElementById('emailTestMessage');
        
        resultsDiv.style.display = 'block';
        
        if (data.success) {
            alertDiv.className = 'alert alert-success';
            messageSpan.textContent = data.message;
        } else {
            alertDiv.className = 'alert alert-danger';
            messageSpan.textContent = data.message;
        }
        
        if (data.details) {
            const detailsHtml = Object.entries(data.details)
                .map(([key, value]) => `<strong>${key}:</strong> ${value}`)
                .join('<br>');
            messageSpan.innerHTML += '<br><br><strong>Configuration Details:</strong><br>' + detailsHtml;
        }
    })
    .catch(error => {
        const resultsDiv = document.getElementById('emailTestResults');
        const alertDiv = document.getElementById('emailTestAlert');
        const messageSpan = document.getElementById('emailTestMessage');
        
        resultsDiv.style.display = 'block';
        alertDiv.className = 'alert alert-danger';
        messageSpan.textContent = 'Error testing email configuration: ' + error.message;
    })
    .finally(() => {
        this.disabled = false;
        this.textContent = 'Test Email Configuration';
    });
});
</script>

