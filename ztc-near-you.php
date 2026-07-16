<?php include_once 'header.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="text-center mb-4">ZTC Near You</h1>
            <div class="card shadow-lg mb-5">
                <div class="card-body p-5">
                    <div class="row">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <h2>Find Your Nearest ZTC Location</h2>
                            <p class="lead">With hundreds of locations nationwide, there's always a ZTC office near you.</p>
                            <p>Visit any of our locations for package drop-off, pickup, or to access our full range of shipping and logistics services. Our friendly staff is ready to assist you with all your shipping needs.</p>
                            <div class="mt-4">
                                <h3>Search By:</h3>
                                <form class="mt-3" id="locationSearchForm">
                                    <div class="mb-3">
                                        <label for="citySearch" class="form-label">City</label>
                                        <input type="text" class="form-control" id="citySearch" placeholder="Enter your city">
                                    </div>
                                    <div class="mb-3">
                                        <label for="postalCode" class="form-label">Postal Code</label>
                                        <input type="text" class="form-control" id="postalCode" placeholder="Enter postal code">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Find Locations</button>
                                </form>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="map-container rounded" style="height: 400px; background-color: #f0f0f0;">
                                <iframe id="locationMap" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3619.476203562493!2d67.05761707537825!3d24.882829444974164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33eea231d0f0b%3A0x8fe51e0a3a77c44d!2sM%26P%20Express%20Logistics%20(Pvt.)%20Ltd.!5e0!3m2!1sen!2s!4v1689863433036!5m2!1sen!2s" 
                                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="mb-4">Popular Locations</h3>
            <div class="row" id="locationsContainer">
                <!-- Default locations can remain here or be removed -->
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cityMaps = {
        'karachi': 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115348.25378980086!2d67.0151413582031!3d24.882830000000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e06651d4bbf%3A0x9cf92f44555a0c23!2sKarachi%2C%20Pakistan!5e0!3m2!1sen!2s!4v1689863433036!5m2!1sen!2s',
        'lahore': 'https://www.google.com/maps/embed?pb=... (use your valid iframe link)',
        'islamabad': 'https://www.google.com/maps/embed?pb=... (use your valid iframe link)'
        // Add more cities as needed
    };

    function getMapUrl(city) {
        return cityMaps[city.toLowerCase()] || cityMaps['karachi'];
    }

    const searchForm = document.getElementById('locationSearchForm');
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const city = document.getElementById('citySearch').value.trim();
        if (city) {
            const mapUrl = getMapUrl(city);
            document.getElementById('locationMap').src = mapUrl;
            generateRandomLocations(city);
            document.querySelector('.map-container').scrollIntoView({ behavior: 'smooth' });
        }
    });

    function generateRandomLocations(city) {
        const locationsContainer = document.getElementById('locationsContainer');
        locationsContainer.innerHTML = '';
        const areas = ['Downtown', 'North', 'South', 'East', 'West', 'Central', 'Business District'];
        const streets = ['Main Street', 'Park Avenue', 'Commercial Road', 'Market Street', 'Mall Road'];

        for (let i = 0; i < 3; i++) {
            const area = areas[Math.floor(Math.random() * areas.length)];
            const street = streets[Math.floor(Math.random() * streets.length)];
            const number = Math.floor(Math.random() * 500) + 1;
            const phone1 = Math.floor(Math.random() * 9000) + 1000;
            const phone2 = Math.floor(Math.random() * 9000) + 1000;

            const html = `
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">ZTC Branch - ${city} ${area}</h5>
                            <p class="card-text">
                                <i class="fas fa-map-marker-alt me-2 text-danger"></i> ${number} ${street}, ${city} ${area}<br>
                                <i class="fas fa-phone-alt me-2 text-primary"></i> (0${Math.floor(Math.random() * 10)}1) ${phone1}-${phone2}<br>
                                <i class="fas fa-clock me-2 text-success"></i> Mon-Sat: 9:00 AM - 6:00 PM
                            </p>
                            <a href="#" class="btn btn-outline-primary btn-sm location-link" data-city="${city}">Get Directions</a>
                        </div>
                    </div>
                </div>`;
            locationsContainer.innerHTML += html;
        }

        // Attach event listeners to new links
        attachLocationLinks();
    }

    function attachLocationLinks() {
        document.querySelectorAll('.location-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const city = this.getAttribute('data-city');
                const mapUrl = getMapUrl(city);
                document.getElementById('locationMap').src = mapUrl;
                document.querySelector('.map-container').scrollIntoView({ behavior: 'smooth' });
            });
        });
    }

    attachLocationLinks(); // Initial call if there are default locations
});
</script>

<?php include_once 'footer.php'; ?>
