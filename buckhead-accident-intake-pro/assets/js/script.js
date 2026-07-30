document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('bhg-intake-form');
    if (!form) return;

    // Set hidden tracking fields
    document.getElementById('current_url').value = window.location.href;
    document.getElementById('referring_url').value = document.referrer || '';

    // Set landing URL only if it doesn't exist in session storage
    let landingUrl = sessionStorage.getItem('bhg_landing_url');
    if (!landingUrl) {
        landingUrl = window.location.href;
        sessionStorage.setItem('bhg_landing_url', landingUrl);
    }
    document.getElementById('landing_url').value = landingUrl;

    const steps = Array.from(document.querySelectorAll('.bhg-step'));
    const progressBar = document.getElementById('bhg-progress-bar');
    const stepCounter = document.getElementById('current-step');
    const btnNext = document.getElementById('bhg-btn-next');
    const btnBack = document.getElementById('bhg-btn-back');
    const btnSubmit = document.getElementById('bhg-btn-submit');
    const errorMsg = document.getElementById('bhg-error-message');
    const successMsg = document.getElementById('bhg-success-message');
    const navButtons = document.querySelector('.bhg-nav-buttons');

    let currentStepIndex = 0;
    const totalSteps = steps.length;

    function updateProgress() {
        const progress = ((currentStepIndex + 1) / totalSteps) * 100;
        progressBar.style.width = progress + '%';
        stepCounter.textContent = currentStepIndex + 1;
    }

    function checkStepValidity() {
        const currentStep = steps[currentStepIndex];
        let isValid = true;

        // Check required radios
        const radios = currentStep.querySelectorAll('input[type="radio"]');
        if (radios.length > 0) {
            const checked = currentStep.querySelector('input[type="radio"]:checked');
            isValid = !!checked;
        }

        // Check required text/textarea/checkbox
        const requiredInputs = currentStep.querySelectorAll('input[required], textarea[required]');
        requiredInputs.forEach(input => {
            if (input.type === 'checkbox') {
                if (!input.checked) isValid = false;
            } else {
                if (!input.value.trim()) isValid = false;
            }
        });

        if (currentStepIndex === totalSteps - 1) {
            btnSubmit.disabled = !isValid;
        } else {
            btnNext.disabled = !isValid;
        }
    }

    function goToStep(index, direction) {
        if (index < 0 || index >= totalSteps) return;

        const currentStep = steps[currentStepIndex];
        const nextStep = steps[index];

        // Animation classes
        currentStep.classList.remove('active', 'slide-in-left', 'slide-in-right', 'slide-out-left', 'slide-out-right');
        nextStep.classList.remove('active', 'slide-in-left', 'slide-in-right', 'slide-out-left', 'slide-out-right');

        if (direction === 'next') {
            currentStep.classList.add('slide-out-left');
            nextStep.classList.add('slide-in-right');
        } else {
            currentStep.classList.add('slide-out-right');
            nextStep.classList.add('slide-in-left');
        }

        setTimeout(() => {
            currentStep.classList.remove('active', 'slide-out-left', 'slide-out-right');
            nextStep.classList.add('active');
            nextStep.classList.remove('slide-in-left', 'slide-in-right');
        }, 400); // match CSS animation duration

        currentStepIndex = index;
        updateProgress();

        // Update buttons
        if (currentStepIndex > 0) {
            btnBack.classList.remove('bhg-hidden');
        } else {
            btnBack.classList.add('bhg-hidden');
        }

        if (currentStepIndex === totalSteps - 1) {
            btnNext.classList.add('bhg-hidden');
            btnSubmit.classList.remove('bhg-hidden');
        } else {
            btnNext.classList.remove('bhg-hidden');
            btnSubmit.classList.add('bhg-hidden');
        }

        checkStepValidity();
    }

    // Event Listeners for inputs to trigger validity check
    form.addEventListener('input', checkStepValidity);
    form.addEventListener('change', (e) => {
        checkStepValidity();

        // Auto-advance on radio select
        if (e.target.type === 'radio') {
            // Update UI selected class
            const group = e.target.closest('.bhg-radio-group');
            if (group) {
                group.querySelectorAll('label').forEach(lbl => lbl.classList.remove('selected'));
                e.target.closest('label').classList.add('selected');
            }

            // Short delay then advance
            setTimeout(() => {
                if (currentStepIndex < totalSteps - 1) {
                    goToStep(currentStepIndex + 1, 'next');
                }
            }, 300);
        }
    });

    btnNext.addEventListener('click', () => {
        goToStep(currentStepIndex + 1, 'next');
    });

    btnBack.addEventListener('click', () => {
        goToStep(currentStepIndex - 1, 'prev');
    });

    // Form Submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        if (btnSubmit.disabled) return;

        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Submitting...';
        btnBack.classList.add('bhg-hidden');
        errorMsg.classList.add('bhg-hidden');

        const formData = new FormData(form);
        formData.append('action', 'bhg_submit_intake_form');
        formData.append('nonce', bhg_intake_ajax.nonce);

        fetch(bhg_intake_ajax.url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                form.classList.add('bhg-hidden');
                document.querySelector('.bhg-progress-wrapper').classList.add('bhg-hidden');
                navButtons.classList.add('bhg-hidden');
                successMsg.classList.remove('bhg-hidden');
            } else {
                throw new Error(data.data.message || 'Submission failed');
            }
        })
        .catch(error => {
            errorMsg.textContent = error.message;
            errorMsg.classList.remove('bhg-hidden');
            btnSubmit.disabled = false;
            btnSubmit.textContent = 'Submit';
            btnBack.classList.remove('bhg-hidden');
        });
    });

    // Initialize
    updateProgress();
    checkStepValidity();
});
