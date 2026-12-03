/**
 * Special Offer Form JS
 */

document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('bhg-so-lead-form');
    if (!form) return;

    var submitBtn = document.getElementById('bhg-so-lead-submit-btn');
    var messageBox = document.getElementById('bhg-so-lead-form-messages');

    // Populate hidden fields
    document.getElementById('bhg-so-lead-landing-url').value = window.location.href;
    document.getElementById('bhg-so-lead-current-url').value = window.location.href;
    document.getElementById('bhg-so-lead-referrer').value = document.referrer;
    document.getElementById('bhg-so-lead-page-title').value = document.title;

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // UI updates
        var originalBtnText = submitBtn.textContent || submitBtn.innerText;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
        messageBox.style.display = 'none';
        messageBox.className = '';
        messageBox.innerHTML = '';

        // Prepare data
        var formData = new FormData(form);
        formData.append('action', 'bhg_so_submit_form');
        formData.append('nonce', bhgSoLeadData.nonce);

        // Fetch API request
        fetch(bhgSoLeadData.ajax_url, {
            method: 'POST',
            body: formData,
        })
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            if (data.success) {
                // Redirect on success
                window.location.href = data.data.redirect_url;
            } else {
                // Show error message
                submitBtn.disabled = false;
                submitBtn.textContent = originalBtnText;
                messageBox.className = 'error';
                messageBox.innerHTML = data.data.message || 'An error occurred. Please try again.';
                messageBox.style.display = 'block';
            }
        })
        .catch(function(error) {
            submitBtn.disabled = false;
            submitBtn.textContent = originalBtnText;
            messageBox.className = 'error';
            messageBox.innerHTML = 'A network error occurred. Please try again.';
            messageBox.style.display = 'block';
            console.error('Error:', error);
        });
    });
});
