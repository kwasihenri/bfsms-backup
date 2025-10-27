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
<!-- <div> -->
    <?php

    $data = "";

    $sql = "SELECT * FROM teachers where id = '{$_GET['id']}'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data .= "<div class='card'>
                        <img src='../teacherUploads/" . $row['image'] . "' class='card-img-top' alt='profile image of teacher'/>
                        <div class='card-body'>
                            <h5 class='card-title'></h5>
                            <p class='card-text'>Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                        </div>
                        <ul class='list-group list-group-light list-group-small'>
                            <li class='list-group-item px-4'>Name: " . $row['fname'] . " " . $row['lname'] . "</li>
                            <li class='list-group-item px-4'>Email : " . $row['email'] . "</li>
                            <li class='list-group-item px-4'>Phone: " . $row['phone'] . "</li>
                            <li class='list-group-item px-4'>D-O-B: " . $row['dob'] . "</li>
                            <li class='list-group-item px-4'>Address: " . $row['address'] . "</li>
                            <li class='list-group-item px-4'>city: " . $row['city'] . "</li>
                            <li class='list-group-item px-4'>state: " . $row['gender'] . "</li>
                            <li class='list-group-item px-4'>Father Name: " . $row['father'] . "</li>
                        </ul>
                        <div class='card-body'>
                            <a href='index.php?v=teachers' class='card-link' style='text-decoration: none; background-color: black; padding: 10px; border-radius: 8px; color: white;'>Back</a>
                            <a href='index.php' class='card-link' style='text-decoration: none; background-color: brown; padding: 10px; border-radius: 8px; color: white; margin-left: 2%;'>Main Page</a>
                        </div>
                    </div>";
        }
        echo $data;
    }
    ?>

</div>