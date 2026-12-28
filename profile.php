<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (!isset($_GET["id"])) {
        die("Get request is missing parameters that specify the user");
    }
}
else {
    die("This page only supports get requests");
}

require('db_connect.php');
require('db_functions.php');
// page will die if the user with specified id doesn't exist
$profile_username = uid_get_data($_GET["id"],"username");
$name = uid_get_data($_GET["id"],"name");
if (is_null($name) || $name === "") {
    $name = "-";
}
$about = uid_get_data($_GET["id"],"about");
if (is_null($about) || $about === "") {
    $about = "-";
}
$picture = uid_get_data($_GET["id"],"picture_file");
if (is_null($picture) || $picture === "") {
    $picture = "profilepics/user_default.png";
}
$visibility = uid_get_data($_GET["id"],"is_public");
if ($visibility === 0) {
    if (!isset($_SESSION["user_id"])) {
        die("This profile is private, only logged in users can view it");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap');
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/profile.css">
    <script src="js/profile.js" defer></script>
    <script src="js/mark_fields.js" defer></script>
    <script src="js/admin_profile_control.js" defer></script>
    <title><?php echo htmlspecialchars($profile_username)."'s profile"?></title>
</head>
<body>
    <header>
        <a href="index.php">Climbable</a>
        <a href="search.php">Find climbers</a>
        <div id="account">
            <?php
            if (isset($_SESSION["user_id"])) {
                if ($_GET["id"] == $_SESSION["user_id"]) {
                    echo "<a href='logout.php'>Log out</a>";
                }
                else {
                    echo "<a href='profile.php?id=".$_SESSION["user_id"]."'>Profile</a>";
                }
            }
            else {
                echo <<<html
                <a href="login.php">Log in</a>
                <a href="signup.php">Sign up</a>
                html;
            }
            
            ?>
        </div>
    </header>
    <div id="profile">
        <div id="profile-pic">
            <img src="<?php echo htmlspecialchars($picture, ENT_QUOTES); ?>" alt="profile picture">
        </div>
        <div id="profile-description">
            <strong>Username</strong><br><span><?php echo htmlspecialchars($profile_username);?></span><br>
            <strong>Name</strong><br><span><?php echo htmlspecialchars($name);?></span><br>
            <strong>About</strong><br><span><?php echo htmlspecialchars($about);?></span>
        </div>
        <?php
        if (isset($_SESSION["user_id"]) && $_SESSION["user_id"] == $_GET["id"]) {
            echo <<<html
            <div id="action-buttons">
                <button type="button" class="action-button">Post climb</button>
                <button type="button" class="action-button">Settings</button>
            </div>
            html;
        }

        if (isset($_SESSION["user_id"]) && $_GET["id"] != $_SESSION["user_id"] && uid_get_data($_SESSION["user_id"],"is_admin")) { 
            echo  <<<html
            <div id="admin-action-buttons">
                <button type="button" class="action-button" id="delete-button">Delete</button>
                <form id="delete-user-profile" action="profile_update.php" method="post">
            html;
                    echo '<input type="hidden" name="uid_to_delete" value="'.$_GET["id"].'">';
            echo <<<html
                    <span>Are you sure you want to delete this user's profile?</span><br>
                    <div>
                        <button type="submit" id="delete-confirm-button">Delete</button>
                        <button type="button" id="delete-cancel-button">Cancel</button>
                    </div>
                </form>
            </div>
            html;
        }
        ?>
    </div>
    <div id="table-container">
    <?php
    $page = isset($_GET["page"]) && intval($_GET["page"]) > 0 ? intval($_GET["page"]) : 1;
    $stmt = $conn->prepare("SELECT COUNT(*) AS total_posts FROM posts WHERE user_id = ?");
    $stmt->bind_param("i", $_GET["id"]);
    $stmt->execute();
    $res = $stmt->get_result();
    $stmt->close();
    $row = $res->fetch_assoc();
    $total_posts = $row["total_posts"];
    
    if ($total_posts > 0) {
        $total_pages = ceil($total_posts/10);
        if ($page > $total_pages) {
            $conn->close();
            die("This page doesn't exist");
        }
        $offset = ($page-1)*10;
        $stmt2 = $conn->prepare("SELECT id, grade, name, location, description, video_file, post_date FROM posts WHERE user_id = ? ORDER BY id DESC LIMIT 10 OFFSET ?");
        $stmt2->bind_param("ii", $_GET["id"], $offset);
        $stmt2->execute();
        $res2 = $stmt2->get_result();
        $stmt2->close();
        $conn->close();
        echo <<<html
        <table>
        <thead>
            <tr>
                <th>Grade</th>
                <th>Name</th>
                <th>Location</th>
                <th>Description</th>
                <th>Video</th>
                <th>Published at</th>
            </tr>
        </thead>
        <tbody>
        html;
        $is_owner = isset($_SESSION["user_id"]) && $_SESSION["user_id"] == $_GET["id"];
        while($row2 = $res2->fetch_assoc()) {
            echo "<tr>";

            echo "<td>";
            if ($is_owner) { echo "<button class='post-delete-button' type='button' data-post-id='".$row2["id"]."'>Delete</button>"; }
            echo htmlspecialchars($row2["grade"])."</td>";

            echo "<td>".htmlspecialchars($row2["name"] === "" ? "-" : $row2["name"])."</td>";
            echo "<td>".htmlspecialchars($row2["location"])."</td>";
            echo "<td>".htmlspecialchars($row2["description"] === "" ? "-" : $row2["description"])."</td>";
            if ($row2["video_file"] === NULL) {
                echo "<td>-</td>";
            }
            else {
                echo "<td><a href='".$row2["video_file"]."'>".basename($row2["video_file"])."</a>"."</td>";
            }
            $post_date = new DateTime($row2["post_date"]);
            $post_date = $post_date->format('d.m.Y H:i:s');
            echo "<td>".$post_date."</td>";
            echo "</tr>";
        }
        echo <<<html
        </tbody>
        </table>
        html;

        echo "<div id='page-buttons'>";
        if ($page > 1) {
            echo "<a id='arrow-button' href='?id=".$_GET["id"]."&page=".$page-1 . "'>&laquo;</a>";
        }
        for ($i = 1; $i <= $total_pages; $i++) {
            echo $i === $page ? "<a id='cur-page-button' href='?id=".$_GET["id"]."&page=".$i . "'>$i</a>" : "<a href='?id=".$_GET["id"]."&page=".$i . "'>$i</a>";
        }
        if ($page < $total_pages) {
            echo "<a id='arrow-button' href='?id=".$_GET["id"]."&page=".$page+1 . "'>&raquo;</a>";
        } 
        echo "</div>";
    }
    else {
        echo "<div class='message'>Nothing posted yet</div>";
    }
    ?>
    </div>
    <?php
    if (isset($_SESSION["user_id"]) && $_SESSION["user_id"] == $_GET["id"]) {
        echo <<<html
        <div id="post-overlay">
            <form id="post-form" method="post" enctype="multipart/form-data" action="post_process.php">
                <button id="btn-close">&times;</button>
                <div id="form-error">
                </div>
                <div class="field">
                    <label for="grade">Grade:</label><span class="required">*</span><br>
                    <select id="grade" name="grade" required>
                        <option value="" disabled selected>Select a grade</option>
                        <option value="V1">V1</option>
                        <option value="V2">V2</option>
                        <option value="V3">V3</option>
                        <option value="V4">V4</option>
                        <option value="V5">V5</option>
                        <option value="V6">V6</option>
                        <option value="V7">V7</option>
                        <option value="V8">V8</option>
                        <option value="V9">V9</option>
                        <option value="V10">V10</option>
                        <option value="V11">V11</option>
                        <option value="V12">V12</option>
                        <option value="V13">V13</option>
                        <option value="V14">V14</option>
                        <option value="V15">V15</option>
                        <option value="V16">V16</option>
                        <option value="V17">V17</option>
                    </select>
                </div>
                <div class="field">
                    <label for="name">Name:</label><br>
                    <input type="text" id="name" name="name" placeholder="Name of the climb" autocomplete="off" maxlength="60">
                </div>
                <div class="field">
                    <label for="location">Location:</label><span class="required">*</span><br>
                    <input type="text" id="location" name="location" placeholder="Where did you climb" required autocomplete="off" maxlength="60">
                </div>
                <div class="field">
                    <label for="description">Description:</label><br>
                    <textarea id="description" name="description" placeholder="Tell people more about the climb" rows="3" cols="30" maxlength="256"></textarea>
                </div>
                <div class="field">
                    <label for="video">Video:</label><br>
                    <input type="file" id="video" name="video" accept="video/*">
                </div>
                <div id="submit-div">
                    <button type="submit">Create post</button>
                </div>
            </form>
        </div>
        <div id="delete-post-overlay">
            <form id="delete-user-post" action="profile_update.php" method="post">
                <input type="hidden" name="post_id_to_delete" id="delete-post-id">
                <span>Are you sure you want to delete this post?</span>
                <div>
                    <button type="submit">Confirm</button>
                    <button type="button" id="cancel-delete-post">Cancel</button>
                </div>
            </form>
        </div>
        html;
    }
    ?>
    
</body>
</html>