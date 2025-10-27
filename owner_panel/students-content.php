<div class="students-box">
    <div class="select">
        <select class="form-select" aria-label="Default select example" id="form-select">
            <?php include_once("partials/_select_classes.php"); ?>
        </select>
    </div>
    <div class="teacher-list">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col">Sr_NO</th>
                    <th scope="col">NAME</th>
                    <th scope="col">Class & Section</th>
                    <th scope="col">MORE DETAILS</th>
                </tr>
            </thead>
            <tbody id="tb">

            </tbody>
        </table>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            function load_table() {
                $.ajax({
                    url: "fetch-data/fetch-student.php",
                    method: "POST",
                    success: function(data) {
                        $("#tb").html(data);
                    }
                });
            }
            load_table();

            $("#form-select").change(function() {
                var select = $(this).val();
                $.ajax({
                    url: "fetch-data/select-students.php",
                    type: "POST",
                    data: {
                        select: select
                    },
                    success: function(data) {
                        $("#tb").html(data);
                    }
                });
            });

            $("#search-student").on("keyup", function() {
                var search = $(this).val();
                $.ajax({
                    url: "fetch-data/search-student.php",
                    type: "POST",
                    data: {
                        search: search
                    },
                    success: function(data) {
                        $("#tb").html(data);
                    }
                });
            });


        });
    </script>
</div>