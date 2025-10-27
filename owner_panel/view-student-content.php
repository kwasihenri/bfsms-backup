<style type="text/css">
    

    .detail {
        height: auto;
        width: 100%;
        display: flex;
        justify-content: center;
        flex-direction: row;
        position: relative;
    }
    .detail .card {
            /* position: absolute; */
            /* margin-top: 5%; */
            /* top: 0; */
            width: 40%;
        }

    @media (max-width: 700px) {
        .card {
            width: 80%;
        }
    }
</style>
<div class="detail">
        <?php

        $data = "";

        $sql = "SELECT * FROM students where id = '{$_GET['id']}'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data .= "<div class='card'>
                    <img src='../studentUploads/" . $row['image'] . "' class='card-img-top' alt='profile image of teacher'/>
                    <div class='card-body'>
                        <h5 class='card-title'></h5>
                        <p class='card-text'>Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    </div>
                    <ul class='list-group list-group-light list-group-small'>
                        <li class='list-group-item px-4'>Name: " . $row['fname'] . " " . $row['lname'] . "</li>
                        <li class='list-group-item px-4'>Email : " . $row['email'] . "</li>
                        <li class='list-group-item px-4'>Father Name: " . $row['father'] . "</li>
                        <li class='list-group-item px-4'>Gender : " . $row['gender'] . "</li>
                        <li class='list-group-item px-4'>Phone: " . $row['phone'] . "</li>
                        <li class='list-group-item px-4'>D-O-B: " . $row['dob'] . "</li>
                        <li class='list-group-item px-4'>Address: " . $row['address'] . "</li>
                        <li class='list-group-item px-4'>city: " . $row['city'] . "</li>
                        <li class='list-group-item px-4'>state: " . $row['state'] . "</li>
                    </ul>
                    <div class='card-body'>
                        <a href='index.php' class='card-link'><button style='height: 35px; width: 100px; background-color: green; color: white; border: none; border-radius: 8px; text-decoration: none;'>Dashboard</button></a>
                        <a href='index.php?v=students' class='card-link' style='text-decoration: none; background-color: black; padding: 10px; border-radius: 8px; color: white;'>Back</a>
                        <a href='index.php?v=va&id=" . $row['id'] . "' class='card-link'><button id='attendence' data-id='" . $row['id'] . "' style='height: 35px; width: 100px; background-color: #4f4446; color: white; border: none; border-radius: 8px; text-decoration: none;'>Attendence</button></a>
                    </div>
                </div>";
            }
            echo $data;
        }
        ?>
    </div>