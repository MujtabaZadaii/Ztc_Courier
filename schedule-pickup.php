<?php include_once 'header.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="text-center mb-4">Schedule A Pickup</h1>
            <div class="card shadow-lg">
                <div class="card-body p-5">
                    <div class="row">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <h2>Request a Pickup at Your Convenience</h2>
                            <p class="lead">Let us come to you! Schedule a pickup at a time that works for your schedule.</p>
                            <p>Our professional couriers will arrive at your specified location to collect your shipment, saving you time and hassle.</p>

                            <h3 class="mt-4">How It Works:</h3>
                            <ol class="mt-3">
                                <li class="mb-2">Fill out the pickup request form</li>
                                <li class="mb-2">Select your preferred date and time</li>
                                <li class="mb-2">Prepare your package for collection</li>
                                <li class="mb-2">Our courier will arrive at the scheduled time</li>
                                <li>Track your shipment online</li>
                            </ol>
                        </div>

                        <div class="col-md-6">
                            <form id="pickupForm" class="p-4 bg-light rounded needs-validation" novalidate>
                                <h3 class="mb-4">Pickup Request Form</h3>

                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="name" required>
                                    <div class="invalid-feedback">Please enter your full name</div>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" required>
                                    <div class="invalid-feedback">Please enter a valid email address</div>
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" required>
                                    <div class="invalid-feedback">Please enter your phone number</div>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Pickup Address</label>
                                    <textarea class="form-control" id="address" rows="3" required></textarea>
                                    <div class="invalid-feedback">Please enter your pickup address</div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="date" class="form-label">Preferred Date</label>
                                        <input type="date" class="form-control" id="date" required>
                                        <div class="invalid-feedback">Please select a date</div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="time" class="form-label">Preferred Time</label>
                                        <select class="form-select" id="time" required>
                                            <option value="">Select Time</option>
                                            <option value="morning">9:00 AM - 12:00 PM</option>
                                            <option value="afternoon">12:00 PM - 3:00 PM</option>
                                            <option value="evening">3:00 PM - 6:00 PM</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a time slot</div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Schedule Pickup</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header border-0">
        <h5 class="modal-title w-100" id="successModalLabel">Thank You!</h5>
      </div>
      <div class="modal-body">
        <p class="fs-5">Thank you for scheduling your pickup.<br>Our team will respond shortly.</p>
      </div>
      <div class="modal-footer border-0 justify-content-center">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
// Bootstrap validation + modal trigger
(function () {
    'use strict'
    const form = document.getElementById('pickupForm');

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        event.stopPropagation();

        if (form.checkValidity()) {
            // If valid, show modal
            var successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();
            form.classList.remove('was-validated');
            form.reset();
        } else {
            form.classList.add('was-validated');
        }
    }, false);
})();
</script>

<?php include_once 'footer.php'; ?>
