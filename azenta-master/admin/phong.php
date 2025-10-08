<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin Loại Phòng Trọ và Phòng Trọ</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <h5 class="card-header">Thông tin Loại Phòng Trọ và Phòng Trọ</h5>
                <div class="card-body">
                    <form action="process.php" method="post">
                        <div class="form-group">
                            <label for="lp_ten">Tên loại phòng:</label>
                            <input type="text" id="lp_ten" name="lp_ten" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="phong_ten">Tên phòng:</label>
                            <input type="text" id="phong_ten" name="phong_ten" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="nt_id">ID Khu trọ:</label>
                            <input type="text" id="nt_id" name="nt_id" class="form-control" required>
                        </div>
                        <button type="submit" name="submitPhong" class="btn btn-primary">Lưu thông tin</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
