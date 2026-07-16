<?php include_once 'header.php';?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="text-center mb-4">Rate Calculator</h1>
            <div class="card shadow-lg">
                <div class="card-body p-5">
                    <div class="row">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <h2>Calculate Shipping Rates</h2>
                            <p class="lead">Get instant shipping rate estimates for your packages.</p>
                            <p>Our rate calculator provides accurate pricing information based on package dimensions, weight, and destination. Plan your shipping budget with confidence.</p>
                            
                            <div class="alert alert-info mt-4">
                                <h4><i class="fas fa-info-circle me-2"></i> Did You Know?</h4>
                                <p class="mb-0">ZTC offers special discounted rates for regular customers and bulk shipments. Contact our sales team to learn more about our corporate packages.</p>
                            </div>
                            
                            <h3 class="mt-4">Shipping Options:</h3>
                            <ul class="list-group list-group-flush mt-3">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Standard Delivery
                                    <span class="badge bg-primary rounded-pill">2-3 days</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Express Delivery
                                    <span class="badge bg-success rounded-pill">Next day</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Same Day Delivery
                                    <span class="badge bg-danger rounded-pill">Same day</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    International Shipping
                                    <span class="badge bg-info rounded-pill">3-7 days</span>
                                </li>
                            </ul>
                            
                            <!-- Result Display Section (Initially Hidden) -->
                            <div id="rateResult" class="mt-4 p-4 bg-light rounded" style="display: none;">
                                <h3 class="mb-3">Estimated Shipping Cost</h3>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Base Rate:</span>
                                    <span id="baseRate" class="fw-bold">PKR 0</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Weight Charges:</span>
                                    <span id="weightCharges" class="fw-bold">PKR 0</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Distance Charges:</span>
                                    <span id="distanceCharges" class="fw-bold">PKR 0</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Service Fee:</span>
                                    <span id="serviceFee" class="fw-bold">PKR 0</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fs-5">Total Cost:</span>
                                    <span id="totalCost" class="fs-5 fw-bold text-primary">PKR 0</span>
                                </div>
                                <div class="mt-3 small text-muted">
                                    <i class="fas fa-info-circle me-1"></i> This is an estimate. Actual charges may vary based on final measurements and service availability.
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <form id="rateCalculatorForm" class="p-4 bg-light rounded">
                                <h3 class="mb-4">Calculate Your Rate</h3>
                                <div class="mb-3">
                                    <label class="form-label">Shipment Type</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="shipmentType" id="domestic" value="domestic" checked>
                                        <label class="form-check-label" for="domestic">Domestic</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="shipmentType" id="international" value="international">
                                        <label class="form-check-label" for="international">International</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="originCity" class="form-label">Origin City</label>
                                    <input type="text" class="form-control" id="originCity" required>
                                </div>
                                <div class="mb-3">
                                    <label for="destinationCity" class="form-label">Destination City</label>
                                    <input type="text" class="form-control" id="destinationCity" required>
                                </div>
                                <div class="mb-3">
                                    <label for="weight" class="form-label">Package Weight (kg)</label>
                                    <input type="number" class="form-control" id="weight" min="0.1" step="0.1" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Package Dimensions (cm)</label>
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <input type="number" class="form-control" id="length" placeholder="Length" required>
                                        </div>
                                        <div class="col-4">
                                            <input type="number" class="form-control" id="width" placeholder="Width" required>
                                        </div>
                                        <div class="col-4">
                                            <input type="number" class="form-control" id="height" placeholder="Height" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="service" class="form-label">Service Type</label>
                                    <select class="form-select" id="service" required>
                                        <option value="">Select Service</option>
                                        <option value="standard">Standard Delivery</option>
                                        <option value="express">Express Delivery</option>
                                        <option value="sameday">Same Day Delivery</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Calculate Rate</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- JavaScript for Rate Calculation -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('rateCalculatorForm');
        const resultDiv = document.getElementById('rateResult');

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            // Get weight and round up
            const weight = parseFloat(document.getElementById('weight').value);
            const roundedWeight = Math.ceil(weight);

            // Fixed rate per kg
            const ratePerKg = 1000;
            const totalCost = roundedWeight * ratePerKg;

            // Percentage breakdown
            const baseRate = totalCost * 0.25;
            const weightCharges = totalCost * 0.40;
            const distanceCharges = totalCost * 0.20;
            const serviceFee = totalCost * 0.15;

            // Update the UI
            document.getElementById('baseRate').textContent = 'PKR ' + baseRate.toFixed(2);
            document.getElementById('weightCharges').textContent = 'PKR ' + weightCharges.toFixed(2);
            document.getElementById('distanceCharges').textContent = 'PKR ' + distanceCharges.toFixed(2);
            document.getElementById('serviceFee').textContent = 'PKR ' + serviceFee.toFixed(2);
            document.getElementById('totalCost').textContent = 'PKR ' + totalCost.toFixed(2);

            // Show result section
            resultDiv.style.display = 'block';

            // Scroll to result
            resultDiv.scrollIntoView({ behavior: 'smooth' });
        });
    });
</script>



<?php include_once 'footer.php';?>