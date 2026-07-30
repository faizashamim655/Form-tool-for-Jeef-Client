<div id="bhg-intake-form-container" class="bhg-intake-wrapper">
    <div class="bhg-intake-card">

        <!-- Progress Bar -->
        <div class="bhg-progress-wrapper">
            <div class="bhg-progress-bar" id="bhg-progress-bar"></div>
            <div class="bhg-step-counter"><span id="current-step">1</span> of 9</div>
        </div>

        <form id="bhg-intake-form" method="post">
            <input type="hidden" name="current_url" id="current_url" value="">
            <input type="hidden" name="referring_url" id="referring_url" value="">
            <input type="hidden" name="landing_url" id="landing_url" value="">

            <!-- Step 1 -->
            <div class="bhg-step active" data-step="1">
                <h2>When did the incident occur?</h2>
                <div class="bhg-radio-group">
                    <label><input type="radio" name="incident_date" value="Within the last week"> <span>Within the last week</span></label>
                    <label><input type="radio" name="incident_date" value="Within the last month"> <span>Within the last month</span></label>
                    <label><input type="radio" name="incident_date" value="Within the last year"> <span>Within the last year</span></label>
                    <label><input type="radio" name="incident_date" value="Within the last 2 years"> <span>Within the last 2 years</span></label>
                    <label><input type="radio" name="incident_date" value="Greater than 2 years"> <span>Greater than 2 years</span></label>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="bhg-step" data-step="2">
                <h2>What type of vehicle was mainly involved in the accident?</h2>
                <div class="bhg-radio-group">
                    <label><input type="radio" name="vehicle_type" value="Car"> <span>Car</span></label>
                    <label><input type="radio" name="vehicle_type" value="Truck"> <span>Truck</span></label>
                    <label><input type="radio" name="vehicle_type" value="Motorcycle"> <span>Motorcycle</span></label>
                    <label><input type="radio" name="vehicle_type" value="Uber/Lyft"> <span>Uber/Lyft</span></label>
                    <label><input type="radio" name="vehicle_type" value="Commercial Vehicle"> <span>Commercial Vehicle</span></label>
                    <label><input type="radio" name="vehicle_type" value="Pedestrian"> <span>Pedestrian</span></label>
                    <label><input type="radio" name="vehicle_type" value="Bicycle"> <span>Bicycle</span></label>
                    <label><input type="radio" name="vehicle_type" value="Other"> <span>Other</span></label>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="bhg-step" data-step="3">
                <h2>How serious were the injuries from the accident?</h2>
                <div class="bhg-radio-group">
                    <label><input type="radio" name="injury_severity" value="No injuries"> <span>No injuries</span></label>
                    <label><input type="radio" name="injury_severity" value="Minor injuries"> <span>Minor injuries</span></label>
                    <label><input type="radio" name="injury_severity" value="Moderate injuries"> <span>Moderate injuries</span></label>
                    <label><input type="radio" name="injury_severity" value="Serious injuries"> <span>Serious injuries</span></label>
                    <label><input type="radio" name="injury_severity" value="Life threatening injuries"> <span>Life threatening injuries</span></label>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="bhg-step" data-step="4">
                <h2>After the accident, which medical or emergency help did you have?</h2>
                <div class="bhg-radio-group">
                    <label><input type="radio" name="medical_treatment" value="Emergency Room"> <span>Emergency Room</span></label>
                    <label><input type="radio" name="medical_treatment" value="Urgent Care"> <span>Urgent Care</span></label>
                    <label><input type="radio" name="medical_treatment" value="Primary Doctor"> <span>Primary Doctor</span></label>
                    <label><input type="radio" name="medical_treatment" value="Chiropractor"> <span>Chiropractor</span></label>
                    <label><input type="radio" name="medical_treatment" value="Physical Therapy"> <span>Physical Therapy</span></label>
                    <label><input type="radio" name="medical_treatment" value="No Treatment Yet"> <span>No Treatment Yet</span></label>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="bhg-step" data-step="5">
                <h2>Were emergency services (an ambulance) called to the scene?</h2>
                <div class="bhg-radio-group">
                    <label><input type="radio" name="ambulance_called" value="Yes"> <span>Yes</span></label>
                    <label><input type="radio" name="ambulance_called" value="No"> <span>No</span></label>
                    <label><input type="radio" name="ambulance_called" value="Not Sure"> <span>Not Sure</span></label>
                </div>
            </div>

            <!-- Step 6 -->
            <div class="bhg-step" data-step="6">
                <h2>What was the level of property damage to the vehicle (or other property) from the accident?</h2>
                <div class="bhg-radio-group">
                    <label><input type="radio" name="property_damage" value="No Damage"> <span>No Damage</span></label>
                    <label><input type="radio" name="property_damage" value="Minor Damage"> <span>Minor Damage</span></label>
                    <label><input type="radio" name="property_damage" value="Moderate Damage"> <span>Moderate Damage</span></label>
                    <label><input type="radio" name="property_damage" value="Major Damage"> <span>Major Damage</span></label>
                    <label><input type="radio" name="property_damage" value="Vehicle Total Loss"> <span>Vehicle Total Loss</span></label>
                </div>
            </div>

            <!-- Step 7 -->
            <div class="bhg-step" data-step="7">
                <h2>Was the accident your fault, or were you issued a ticket for the accident?</h2>
                <div class="bhg-radio-group">
                    <label><input type="radio" name="fault_status" value="Other Driver Fault"> <span>Other Driver Fault</span></label>
                    <label><input type="radio" name="fault_status" value="My Fault"> <span>My Fault</span></label>
                    <label><input type="radio" name="fault_status" value="Shared Fault"> <span>Shared Fault</span></label>
                    <label><input type="radio" name="fault_status" value="Not Sure"> <span>Not Sure</span></label>
                    <label><input type="radio" name="fault_status" value="Received Ticket"> <span>Received Ticket</span></label>
                </div>
            </div>

            <!-- Step 8 -->
            <div class="bhg-step" data-step="8">
                <h2>Please provide a brief description of the accident</h2>
                <div class="bhg-form-group">
                    <textarea name="description" id="description" rows="5" required></textarea>
                </div>
            </div>

            <!-- Step 9 (Final) -->
            <div class="bhg-step" data-step="9">
                <h2>Contact Information</h2>
                <div class="bhg-form-row">
                    <div class="bhg-form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" name="first_name" id="first_name" required>
                    </div>
                    <div class="bhg-form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" name="last_name" id="last_name" required>
                    </div>
                </div>
                <div class="bhg-form-row">
                    <div class="bhg-form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" name="phone" id="phone" required>
                    </div>
                    <div class="bhg-form-group">
                        <label for="zip">ZIP</label>
                        <input type="text" name="zip" id="zip" required>
                    </div>
                </div>
                <div class="bhg-form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" required>
                </div>

                <div class="bhg-consent">
                    <label>
                        <input type="checkbox" name="consent" id="consent" required>
                        I agree to receive communications.
                    </label>
                </div>
            </div>

            <!-- Success Message (Hidden by default) -->
            <div id="bhg-success-message" class="bhg-hidden">
                <h2>Thank You!</h2>
                <p>Your information has been submitted successfully. We will be in touch shortly.</p>
            </div>

            <!-- Navigation Buttons -->
            <div class="bhg-nav-buttons">
                <button type="button" id="bhg-btn-back" class="bhg-btn bhg-btn-secondary bhg-hidden">Back</button>
                <button type="button" id="bhg-btn-next" class="bhg-btn bhg-btn-primary" disabled>Continue</button>
                <button type="submit" id="bhg-btn-submit" class="bhg-btn bhg-btn-primary bhg-hidden" disabled>Submit</button>
            </div>

            <div id="bhg-error-message" class="bhg-error bhg-hidden"></div>
        </form>
    </div>
</div>
