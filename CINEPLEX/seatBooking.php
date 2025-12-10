<!DOCTYPE html>
<html lang="en">
<head>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seat Booking System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .seat-map {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 20px;
        }
        .seat-row {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }
        .seat {
            width: 40px;
            height: 40px;
            margin: 5px;
            background-color: #ddd;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .seat.booked {
            background-color: #ff8080; /* Booked seats color */
            cursor: not-allowed;
        }
        .seat.selected {
            background-color: #66ccff; /* Selected seats color */
        }
        button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #4caf50;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Seat Booking System</h2>
        <form action="booking.php" method="post">
            <div class="seat-map">
                <?php
                    // Example: 10 rows, 5 seats per row
                    $totalRows = 10;
                    $seatsPerRow = 5;

                    // Simulated data for booked seats (you would fetch this from a database)
                    $bookedSeats = array("A3", "B5", "C2", "D4");

                    for ($row = 1; $row <= $totalRows; $row++) {
                        echo "<div class='seat-row'>";
                        for ($seat = 1; $seat <= $seatsPerRow; $seat++) {
                            $seatName = chr(64 + $row) . $seat; // Convert row number to letter (A, B, C, ...)
                            $class = in_array($seatName, $bookedSeats) ? ' booked' : ''; // Check if seat is booked
                            echo "<span class='seat$class' data-seat='$seatName'>$seatName</span>";
                        }
                        echo "</div>";
                    }
                ?>
            </div>
            <input type="hidden" id="selectedSeats" name="selectedSeats">
            <button type="submit">Book Selected Seats</button>
        </form>
    </div>

    <script>
        // JavaScript to handle seat selection
        document.querySelectorAll('.seat').forEach(seat => {
            seat.addEventListener('click', function() {
                if (!this.classList.contains('booked')) {
                    this.classList.toggle('selected');
                    updateSelectedSeats();
                }
            });
        });

        function updateSelectedSeats() {
            const selectedSeats = Array.from(document.querySelectorAll('.seat.selected'))
                .map(seat => seat.dataset.seat);
            document.getElementById('selectedSeats').value = selectedSeats.join(',');
        }
    </script>
</body>
</html>
