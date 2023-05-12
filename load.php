
<!DOCTYPE html>
<html lang=en>
<head>
	<title>Download</title>
    
    <link rel="stylesheet" type="text/css" href="style.css">
	<style>
        #load{
            background-color: white;
            box-shadow: 0px 0px 20px #cccccc;
            padding-left: 20px;
            padding-right: 20px;
            padding-top: 20px;
            padding-bottom: 20px; 960x350
            width:960px;
            height:350px;
        }
	</style>
</head>
<body>
    <div id="root">
        <?php include "header.html"; ?>
        <div id="content">
            <div id="load">
                <div>
                <form enctype="multipart/form-data" action="" method="post">
                    <p>name: <input required type="text" name="name" /></p>
                    <p>pack: <input required type="file" name="pack" accept=".zip" /></p>
                    <p>video: <input required type="text" name="video" /></p>
                    <p>image: <input required type="file" name="image" accept=".png,.jpeg,.jpg" /></p>
                    <p>franchise: <input required type="text" name="franchise" /></p>
                    <p>type: <select name="type">
                        <option>weapon</option>
                        <option>acsesory</option>
                        <option>mob</option>
                        <option>item</option>
                        <option>decoration</option>
                    </select></p>
                    <p>item: <input required type="text" name="item" /></p>
                    <p><input type="submit" /></p>
                </form>
                </div>
                <div> logs:
                    <?php

                    if(isset($_POST['name'])){
                        include "db-conect.php";
	                    $result = $induction->query("SELECT * FROM mmc WHERE pack LIKE '%".$_FILES['pack']['name']."%'");
                        if($result->num_rows > 0){
                            echo 'файлы уже существуют';
                        } else{
                            echo 'база дополнена ';
                            $sql = "INSERT INTO mmc ( `name`, `pack`, `video.url`, `image.url`, `franchise`, `type`, `item`) VALUES ( ?, ?, ?, ?, ?, ?, ?);";
                            $stmt = $induction->prepare($sql);
                            $stmt->bind_param("sssssss",$_POST['name'], $_FILES['pack']['name'],$_POST['video'],$_FILES['image']['name'],$_POST['franchise'],$_POST['type'],$_POST['item']);
                            $stmt->execute();
                            if(move_uploaded_file($_FILES['pack']['tmp_name'], 'packs/'.$_FILES['pack']['name'])){
                                echo 'пак загружен ';
                            } else{
                                echo 'пак потерян ';
                            }
                            if(move_uploaded_file($_FILES['image']['tmp_name'], 'images/'.$_FILES['image']['name'])){
                                echo 'картинка загружена';
                            } else{
                                echo 'картинка потеряна';
                            }
                        }
    
                    } else{
                        echo 'none';
                    }
?>
                </div>
            </div>
        </div>
        <div id="footer">

        </div>
    </div>
</body>
</html>