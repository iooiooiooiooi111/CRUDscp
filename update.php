<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update SCP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  </head>
  <body class="container bg-secondary">
      <?php
            include "connection.php";
            
            //update an array
            $row = [];
            
            if(isset($_GET['update']))
            {
                $id = $_GET['update'];
                //retrieve relevant record
                $recordid = $connection->prepare('select * from scp where id = ?');
                
                if(!$recordid)
                {
                    echo "<div class='alert-danger'>Error preparing record for update</div>";
                    exit;
                }
            }
            
            $recordid->bind_param("i", $id);
            
            if($recordid->execute())
            {
                echo "<div class='alert alert-success'>Record ready for updating</div>";
                $temp = $recordid->get_result();
                $row = $temp->fetch_assoc();
            }
            
            if (isset($_POST ['update']))
            {
                //checks if updates happen 
                $update = $connection->prepare('update scp set subject=?, class=?, containment=?, description=?, image=? where id=? ');
                $update-> bind_param("sssssi", $_POST['subject'], $_POST['class'], $_POST['containment'], $_POST['description'], $_POST['image'], $_POST['id']); 
                
                if($update->execute())
                {
                    echo "<div class='alert alert-primary'>record updated successfully</div>";
                }
                else
                {
                    echo "<div class='alert alert-primary'>error: {$update->error}</div>";
                }
            }
           

       ?>
 <h1>Update a record.</h1>
 <p><a href="index.php" class="btn btn-dark">Back to index page.</a></p>
 <div class="p-3 bg-dark border shadow">
<h1>Update record</h1>
    
    <p><a href="index.php" class="btn btn-danger">Back to index page.</a></p>
    
    <form method="post" action="update.php?update=<?php echo $row['id']; ?>" class="form-group">
        <input type="hidden" name="id" value="<?php echo isset($row['id']) ? $row['id'] : ''; ?>">
        <label>Update SCP:</label>
        <br>
        <input type="text" name="subject" placeholder="subject..." class="form-control" value="<?php echo isset($row['subject']) ? $row['subject'] : ''; ?>">
        <br>
        
        <label>Tagline:</label>
        <br>
        <input type="text" name="class" placeholder="class..." class="form-control" value="<?php echo isset($row['class']) ? $row['class'] : ''; ?>">
        <br>
        
        <label>SCP Containment Measure:</label>
        <br>
        <textarea name="containment" class="form-control"><?php echo isset($row['containment']) ? $row['containment'] : ''; ?></textarea>
        <br>
        
        <label>SCP Description</label>
        <br>
        <textarea name="description" class="form-control"><?php echo isset($row['description']) ? $row['description'] : ''; ?></textarea>
        <br>
        
        <label>Image:</label>
        <br>
        <input type="text" name="image" placeholder="images/name_of_image.png" class="form-control" value="<?php echo isset($row['image']) ? $row['image'] : ''; ?>">
        <br>
        <br>
        
        <input type="submit" name="update" value="Update Record" class="btn btn-primary">
        
    </form>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html>