<?php $schoolId = $_SESSION['school_id']; ?>
<style>
    .page-header {
        padding: 1rem;
        background: linear-gradient(135deg, #0ea5e9, #2563eb, #7c3aed);
    }

    .page-header .title {
        color: #fff
    }

    .payment-card {
        border: 0;
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .06)
    }
</style>
<div class="notices-content">
    <section class="page-header">
        <div class="container">
            <div style="display: flex; align-items: center" class="gap-5">
                <div>
                    <h1 class="h3 h-md-2 fw-bold title mb-1"><i class="fa fa-bullhorn me-2"></i>Notices</h1>
                    <p class="info-text">Create and manage announcements to your institution.</p>
                </div>
                <div>
                    <button onclick="toggleAddModal()" type="button" class="btn btn-light" data-toggle="modal" data-target="#addNoteModal">
                        <i class="fa fa-plus me-1"></i> New Notice
                    </button>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade add-note-modal" id="addNoteModal" tabindex="-1" role="dialog" aria-labelledby="addNoteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addNoteModalLabel">Notice</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" onclick="toggleAddModal()">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" required />

                    <div class="form-outline">
                        <label class="form-label" for="textAreaExample">Message</label>
                        <textarea class="form-control" id="message" required></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" onClick="toggleAddModal()" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="send">Send </button>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <?php
        $sql_query = "SELECT * FROM notice where school_id='$schoolId' ORDER BY s_no DESC";
        $result = mysqli_query($conn, $sql_query);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Sanitize output
                $title = htmlspecialchars($row['title']);
                $body = htmlspecialchars($row['body']);
                echo "<div class='card notice-card mb-3'>
                    <div class='card-header'>
                    Notice
                    </div>
                    <div class='card-body'>
                    <h5 class='card-title'>Title: $title </h5>
                    
                    <p class='card-text'>Body: $body</p>";
                if ($row['file'] != "") {
                    // Validate file path
                    $file_path = '../noticeUploads/' . $row['file'];
                    if (file_exists($file_path)) {
                        echo "<a href='$file_path' download class='btn btn-primary'>Download</a>";
                    } else {
                        echo "<span class='text-danger'>File not found</span>";
                    }
                }
                echo "<button type='button' class='btn btn-danger delete' data-id='" . $row['s_no'] . "' id='delete'><img src='img/trash.svg' id='icon'></button>
                    </div>
                    <small class='text-muted' id='time'><b>" . $row['timestamp'] . "</b></small>
                </div>";
            }
        } else {
            echo "
                    <div class='text-center notice-empty my-5'>
                    <img src='img/thumb.gif' style='height:200px;width:auto' class='mb-3'>
                    <div class='text-muted'>No notices found</div>
                    </div>";
        }
        ?>
    </div>
</div>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.delete').forEach(function(button) {
            button.addEventListener('click', function() {
                var result = window.confirm("Are you sure you want to delete this notice?");
                if (result) {
                    var noticeId = button.getAttribute('data-id');
                    fetch('fetch-data/notice-delete.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: 'noticeId=' + encodeURIComponent(noticeId)
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.text();
                        })
                        .then(data => {
                            //commented by henryk
                            //console.log(data);
                            location.reload();
                            // Handle success response here if needed
                        })
                        .catch(error => {
                            console.error('There was a problem with the fetch operation:', error);
                        });
                } else {
                    //commented by henryk
                    //console.log("Not deleted");
                }
            });
        });
    });
</script>
<script type="text/javascript">
    function toggleAddModal() {
        // alert("open modal")
        const addNoteModal = document.getElementById("addNoteModal");
        if (addNoteModal.classList.contains("show")) {
            addNoteModal.style.display = "none";
            addNoteModal.classList.remove("show");
        } else {
            addNoteModal.style.display = "block";
            addNoteModal.classList.add("show");
        }

        // alert("blocked");
    }
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('send').addEventListener('click', function() {
            var title = document.getElementById('title').value;
            var message = document.getElementById('message').value;

            fetch('fetch-data/send-notice.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 
                        'title=' + encodeURIComponent(title) +
                        '&message=' + encodeURIComponent(message),
                })
                .then(function(response) {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.text();
                })
                .then(function(data) {
                    alert('notice send successfully');
                    location.reload();
                    // You can add more handling here, such as displaying a success message
                })
                .catch(function(error) {
                    console.error('There was a problem with the fetch operation:', error);
                    // You can add more error handling here
                });
        });
    });
</script>


</html>