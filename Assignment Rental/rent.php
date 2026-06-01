<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="nav.css">
        <!--<link rel="stylesheet" href="category.css">-->
        <style type="text/css">
            .car-Rentals-Container {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-around;
                padding: 20px;
                }
            .car {
                border: 1px solid #ddd;
                padding: 16px;
                margin: 16px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                width: calc(33.33% - 32px); /* Adjust width for 3 columns with margin */
                max-width: 300px; /* Maximum width for each car */
                box-sizing: border-box;
            }
            .car img {
                max-width: 100%;
                height: auto;
            }
            .car p {
                margin: 10px 0;
            }
            #clearButton {
                margin-top: 20px;
                padding: 10px 20px;
                background-color: #ff0000;
                color: #ffffff;
                border: none;
                border-radius: 5px;
                cursor: pointer;
            }
            #rentalCost {
                text-align: center;
                margin-top: 20px;
                font-size: 20px;
            }
            #rentalForm {
                text-align: center;
                margin-top: 20px;
                background-color: #fff;
                padding: 20px;
                border-radius: 5px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                max-width: 400px;
                margin: 0 auto;
            }
            #rentalForm label {
                display: block;
                margin-bottom: 10px;
                font-weight: bold;
            }
            #rentalForm input[type="text"],
            #rentalForm input[type="email"],
            #rentalForm input[type="checkbox"] {
                width: calc(100% - 20px);
                padding: 10px;
                margin-bottom: 20px;
                border: 1px solid #ddd;
                border-radius: 5px;
                box-sizing: border-box;
            }
            #rentalForm button[type="submit"] {
                background-color: #007bff;
                color: #fff;
                border: none;
                border-radius: 5px;
                padding: 10px 20px;
                cursor: pointer;
                font-size: 16px;
            }
            #rentalForm button[type="submit"]:hover {
                background-color: #0056b3;
            }
        </style>
        <title>Rentals</title>
    </head>
    <body>
        <div class="top-bar">
            <div class="logo">
                <a href="index.php"><img src="img/carLogo.jpg" alt="RentalCar"></a>
            </div>
        </div>
        
        <div id="rentalCost"></div>
        
        <div id="carRentals" class="car-Rentals-Container">
            
        </div>
        
        <form id="rentalForm">
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" required><br>
            <label for="mobile">Mobile Number:</label><br>
            <input type="text" id="mobile" name="mobile" required><br>
            <label for="email">Email Address:</label><br>
            <input type="email" id="email" name="email" required><br>
            <label for="license">Do you have a valid driver's license?</label>
            <input type="checkbox" id="license" name="license"><br>
            <button type="submit" id="submit">Submit</button>
        </form>
        
        <button id="clearButton">Cancel</button>
        
        <script>
        function fetchJSONFile(path, callback) {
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
        
        function displayCarRentals(cars) { //Code to create the items
            var carRentalsContainer = document.getElementById('carRentals');
            carRentalsContainer.innerHTML = ''; // Clears past listings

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
                                    '<strong>Price per Day:</strong> ' + car.price_per_day + '<br>' +
                                    '<strong>Availability:</strong> ' + car.availability;
                carDiv.appendChild(data);
                
                var quantityLabel = document.createElement('label');
                quantityLabel.textContent = 'Quantity: ';
                carDiv.appendChild(quantityLabel);
                
                var quantityInput = document.createElement('input');
                quantityInput.setAttribute('type', 'number');
                quantityInput.setAttribute('value', '1');
                quantityInput.setAttribute('min', '1');
                quantityInput.setAttribute('placeholder', 'Quantity');
                carDiv.appendChild(quantityInput);
                
                var startDateLabel = document.createElement('label');
                startDateLabel.textContent = 'Date from: ';
                carDiv.appendChild(startDateLabel);
                
                var startDateInput = document.createElement('input');
                startDateInput.setAttribute('type', 'date');
                startDateInput.setAttribute('placeholder', 'Start Date');
                carDiv.appendChild(startDateInput);
                
                var endDateLabel = document.createElement('label');
                endDateLabel.textContent = 'Date to: ';
                carDiv.appendChild(endDateLabel);
                
                var endDateInput = document.createElement('input');
                endDateInput.setAttribute('type', 'date');
                endDateInput.setAttribute('placeholder', 'End Date');
                carDiv.appendChild(endDateInput);


                carRentalsContainer.appendChild(carDiv);
                
                quantityInput.addEventListener('input', calculateRentalCost);
                startDateInput.addEventListener('input', calculateRentalCost);
                endDateInput.addEventListener('input', calculateRentalCost);
            });
        }
        
        function calculateRentalCost() {
            var carDiv = this.parentElement;
            var quantity = parseInt(carDiv.querySelector('input[type="number"]').value);
            var startDate = new Date(carDiv.querySelector('input[type="date"][placeholder="Start Date"]').value);
            var endDate = new Date(carDiv.querySelector('input[type="date"][placeholder="End Date"]').value);
        
            if (!isNaN(quantity) && startDate && endDate && startDate <= endDate) {
                var timeDiff = endDate.getTime() - startDate.getTime();
                var days = Math.ceil(timeDiff / (1000 * 3600 * 24)); // Convert milliseconds to days
                var pricePerDay = parseFloat(carDiv.querySelector('.car p:nth-of-type(4)').innerText.split(':')[1].trim()); // Adjust the selector accordingly
                var rentalCost = quantity * pricePerDay * days;
        
                document.getElementById('rentalCost').innerText = 'Rental Cost: $' + rentalCost.toFixed(2);
            } else {
                document.getElementById('rentalCost').innerText = 'Rental Cost: Invalid inputs';
            }
        }

        
        function clearCarRentals() {
            var carRentalsContainer = document.getElementById('carRentals');
            carRentalsContainer.innerHTML = '';
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "clearRentals.php", true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    console.log("Rentals cleared successfully");
                    // Refresh the displayed rentals after clearing
                    fetchJSONFile('rentedCars.json', function(data) {
                        displayCarRentals(data);
                    });
                }
            };
            xhr.send();
        }
            
        window.onload = function() {    //Displays the items when window boots up
            fetchJSONFile('rentedCars.json', function(data) {
                displayCarRentals(data);
            });
            
            var clearButton = document.getElementById('clearButton');
            clearButton.addEventListener('click', clearCarRentals);
            var clearButton = document.getElementById('submit');
            clearButton.addEventListener('click', clearCarRentals);
        };
        </script>
    </body>
</html>