<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="nav.css">
        <link rel="stylesheet" href="category.css">
        <title>Van</title>
    </head>
    <body>
        <div class="top-bar">
            <div class="logo">
                <a href="index.php"><img src="img/carLogo.jpg" alt="RentalCar"></a>
            </div>
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Search for cars...">
            </div>
            <div class="cart">
                <img src="img/cart.png" alt="Cart">
            </div>
        </div>
        <div class="nav-bar">
            <a href="sedan.php">Sedan</a>
            <a href="wagon.php">Wagon</a>
            <a href="index.php">All Types</a>
            <a href="van.php">Van</a>
            <a href="suv.php">SUV</a>
        </div>
        <div class="brand-bar">
            <a href="#Toyota" id="toyota">Toyota</a>
            <a href="#Volkswagen" id="volkswagen">Volkswagen</a>
            <a href="#BMW" id="bmw">BMW</a>
        </div>

        <div id="carListings" class="car-Listings-Container">

        </div>

        <script>
        function fetchJSONFile(path, callback) {    //Loads the JSON file
            var httpRequest = new XMLHttpRequest();
            httpRequest.onreadystatechange = function() {
                if (httpRequest.readyState === 4 && httpRequest.status === 200) {
                    var data = JSON.parse(httpRequest.responseText);
                    if (callback) {
                        callback(data);
                    }
                }
            };
            httpRequest.open('GET', path);
            httpRequest.send();
        }

        function displayCarListings(cars) { //Code to create the items
            var carListingsContainer = document.getElementById('carListings');
            carListingsContainer.innerHTML = ''; // Clears

            cars.forEach(function(car) {
                var carDiv = document.createElement('div');
                carDiv.classList.add('car');

                var img = document.createElement('img');
                img.src = car.image;
                carDiv.appendChild(img);

                var data = document.createElement('p');
                data.innerHTML = '<strong>Type:</strong> ' + car.type + '<br>' +
                                    '<strong>Brand:</strong> ' + car.brand + '<br>' +
                                    '<strong>Model:</strong> ' + car.model + '<br>' +
                                    '<strong>Quantity:</strong> ' + car.quantity + '<br>' +
                                    '<strong>Price per Day:</strong> ' + car.price_per_day + '<br>' +
                                    '<strong>Availability:</strong> ' + car.availability;
                carDiv.appendChild(data);

                var rentButton = document.createElement('button');
                rentButton.innerText = 'Rent';
                rentButton.classList.add('rent-button');
                carDiv.appendChild(rentButton);

                carListingsContainer.appendChild(carDiv);
            });
        }

        function filterCarListingsByBrand(cars, brand, type) {    //Filters using IDs
            return cars.filter(function(car) {
                return car.brand === brand && car.type === 'Van';
            });
        }

        function filterCarListingsBySearch(cars, searchTerm) {
            const searchTerms = searchTerm.toLowerCase().split(" ");
            return cars.filter(function(car) {
                return searchTerms.every(term =>
                    car.type.toLowerCase().includes(term) || 
                    car.brand.toLowerCase().includes(term) ||
                    car.model.toLowerCase().includes(term)
                );
            });
        }

        function performSearch(data) {
            var searchTerm = document.getElementById('searchInput').value.toLowerCase();
            var filteredCars = filterCarListingsBySearch(data, searchTerm);
            displayCarListings(filteredCars);
        }
        
        window.onload = function() {    //Displays the items when window boots up
            fetchJSONFile('cars.json', function(data) {
                // displayCarListings(data);

                var vans = data.filter(function(car) {
                    return car.type === 'Van';
                });

                displayCarListings(vans);

                document.getElementById('toyota').addEventListener('click', function() {
                    var filteredCars = filterCarListingsByBrand(data, 'Toyota');
                    displayCarListings(filteredCars);
                });
                document.getElementById('volkswagen').addEventListener('click', function() {
                    var filteredCars = filterCarListingsByBrand(data, 'Volkswagen');
                    displayCarListings(filteredCars);
                });
                document.getElementById('bmw').addEventListener('click', function() {
                    var filteredCars = filterCarListingsByBrand(data, 'BMW');
                    displayCarListings(filteredCars);
                });

                document.getElementById('searchInput').addEventListener('input', function() {
                    performSearch(vans);
                });
            });
        };
        </script>
    </body>
</html>