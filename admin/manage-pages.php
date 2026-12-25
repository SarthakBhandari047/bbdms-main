<?php
session_start();
error_reporting(0);
include('includes/config.php');

$pagetype = $_GET['type'] ?? '';
$error = '';
$msg = '';

if (strlen($_SESSION['alogin'] ?? '') == 0) {
    header('location:index.php');
    exit;
} else {
    if (isset($_POST['submit']) && $_POST['submit'] === "Update" && $pagetype !== '') {
        $pagedetails = $_POST['pgedetails'] ?? '';
        $sql = "UPDATE tblpages SET detail=:pagedetails WHERE type=:pagetype";
        $query = $dbh->prepare($sql);
        $query->bindParam(':pagetype', $pagetype, PDO::PARAM_STR);
        $query->bindParam(':pagedetails', $pagedetails, PDO::PARAM_STR);
        $query->execute();
        $msg = "Page data updated successfully";
    }
?>
<!doctype html>
<html lang="en" class="no-js">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="theme-color" content="#3e454c">

    <title>BBDMS | Admin Manage Pages</title>

    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/modern-admin.css">
    <script type="text/JavaScript">
    function MM_jumpMenu(targ, selObj, restore) {
        eval(targ + ".location='" + selObj.options[selObj.selectedIndex].value + "'");
        if (restore) selObj.selectedIndex = 0;
    }
    </script>
    <script type="text/javascript" src="nicEdit.js"></script>
    <script type="text/javascript">
        bkLib.onDomLoaded(function() { nicEditors.allTextAreas() });
    </script>
    <style>
        .errorWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #dd3d36;
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
        .succWrap {
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #5cb85c;
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
    </style>
</head>

<body>
    <?php include('includes/header.php'); ?>
    <div class="ts-main-content">
        <?php include('includes/leftbar.php'); ?>
        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Manage Pages</h2>
                        <div class="row">
                            <div class="col-md-10">
                                <div class="panel panel-default">
                                    <div class="panel-heading">Form fields</div>
                                    <div class="panel-body">
                                        <form method="post" name="chngpwd" class="form-horizontal">
                                            <?php if (!empty($error)) { ?>
                                                <div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error); ?></div>
                                            <?php } else if (!empty($msg)) { ?>
                                                <div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg); ?></div>
                                            <?php } ?>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">select Page</label>
                                                <div class="col-sm-8">
                                                    <select name="menu1" class="form-control" onChange="MM_jumpMenu('parent',this,0)">
                                                        <option value="" <?php echo ($pagetype === '') ? 'selected' : ''; ?>>***Select One***</option>
                                                        <option value="manage-pages.php?type=aboutus" <?php echo ($pagetype === 'aboutus') ? 'selected' : ''; ?>>About Us</option>
                                                        <option value="manage-pages.php?type=donor" <?php echo ($pagetype === 'donor') ? 'selected' : ''; ?>>Why Become Donor</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="hr-dashed"></div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">selected Page</label>
                                                <div class="col-sm-8">
                                                    <?php
                                                    switch ($pagetype) {
                                                        case "terms":
                                                            echo "Terms and Conditions";
                                                            break;
                                                        case "privacy":
                                                            echo "Privacy And Policy";
                                                            break;
                                                        case "aboutus":
                                                            echo "About US";
                                                            break;
                                                        case "donor":
                                                            echo "Why Become Donor";
                                                            break;
                                                        case "faqs":
                                                            echo "FAQs";
                                                            break;
                                                        default:
                                                            echo "";
                                                            break;
                                                    }
                                                    ?>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-4 control-label">Page Details</label>
                                                <div class="col-sm-8">
                                                    <textarea class="form-control" rows="5" cols="50" name="pgedetails" id="pgedetails" placeholder="Page Details" required><?php
                                                        if ($pagetype !== '') {
                                                            $sql = "SELECT detail FROM tblpages WHERE type=:pagetype";
                                                            $query = $dbh->prepare($sql);
                                                            $query->bindParam(':pagetype', $pagetype, PDO::PARAM_STR);
                                                            $query->execute();
                                                            $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                            if ($query->rowCount() > 0) {
                                                                foreach ($results as $result) {
                                                                    echo htmlentities($result->detail);
                                                                }
                                                            }
                                                        }
                                                    ?></textarea>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-8 col-sm-offset-4">
                                                    <button type="submit" name="submit" value="Update" id="submit" class="btn-primary btn">Update</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
<?php } ?>