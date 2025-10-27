<style type="text/css">
    .attendence {
        height: auto;
        width: 100%;
        margin-top: 5%;
        display: flex;
        justify-content: center;
        align-items: center;

    }

    #piechart {
        display: flex;
        flex-direction: column;
        height: 500px;
        width: 600px;
    }

    @media (max-width: 700px) {
        #piechart {
            width: 300px;
            height: 250px;
        }
    }
</style>

<?php
$id = $_GET['id'];
echo "<script>var id='{$id}';</script>";
?>
<div class="attendance-view-box">


    <div class="attendence" id="val">
        <div id="piechart"></div>

    </div>
    <div class='card-body'>
        <a href='index.php' class='card-link'><button style='height: 35px; width: 100px; background-color: green; color: white; border: none; border-radius: 8px; text-decoration: none;'>Dashboard</button></a>
        <a href='index.php?v=students' class='card-link' style='text-decoration: none; background-color: black; padding: 10px; border-radius: 8px; color: white;'>Back</a>
    </div>
</div>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    fetch("fetch-data/fetch-attendence.php", {
            method: 'POST',
            body: JSON.stringify({
                id: id
            }),
        })
        .then(response => response.json())
        .then(data => {
            //commented by henryk
            //console.log(data);
            //commented by henryk
            //console.log(data['present']);
            google.charts.load('current', {
                'packages': ['corechart']
            });
            google.charts.setOnLoadCallback(drawChart);
            var present = data['present'];
            var absent = data['absent'];

            function drawChart() {

                var data = google.visualization.arrayToDataTable([
                    ['Task', 'Hours per Day'],
                    ['Present', present],
                    ['Absent', absent]
                ]);

                var options = {
                    title: 'Student Attendence'
                };

                var chart = new google.visualization.PieChart(document.getElementById('piechart'));

                chart.draw(data, options);
            }

        })
        .catch(error => {

            console.error("Error:", error);
        });
</script>