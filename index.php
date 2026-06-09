<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SCP crud index</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body class="bg-dark">
      <?php include "connection.php"; ?>
      <h1 class="text-center border border-bottem border-1 rounded p-3 bg-dark text-white">Secure. Contain. Protect</h1>
           <nav class="d-flex flex-row justify-content-center">
             <a class="btn btn-info mx-auto d-block" href="create.php">create a SCP entry</a>
              
             <a class="btn btn-danger mx-auto d-block" href="index.php">back to menu</a>
             
             <a class="btn btn-success mx-auto d-block" href="update.php">update SCP.</a>
          </nav>
          <br>
      <div class="d-flex justify-content-center flex-wrap gap-2">
            
              
              <?php foreach($result as $link): ?>
              
                <div>
                      <a class="btn btn-warning" href="index.php?link=<?php echo $link['subject']; ?>"><?php echo $link['subject']; ?></a>
                </div>
                
                
              <?php endforeach; ?>
              
               
           
      </div>
      
    

    

    <div>
        <?php
            
            if(isset($_GET['link']))
            {
                $subject = $_GET['link'];
                
                //prepared statement to get record base on value (get)
                $stmt = $connection->prepare("select * from scp where subject = ?");
                
                $stmt->bind_param("s", $subject);
                
                if(!$stmt->execute())
                {
                    echo "<p>Error in preparing SQL statement</p>";
                    exit;
                }
                
                
                if($stmt->execute())
                {
                    $record = $stmt->get_result();
                    $array = $record->fetch_assoc();
                    
                    //create update variable getvalue base on record ID
                    $update = "update.php?update=" . $array['id'];
                    
                    //delete variable getvalue base on record ID
                    $delete = "index.php?delete=" . $array['id'];
                
                    
                    echo "
                    
                    <div>
                    <br>
                      <h3 class='text-center mx-auto d-block text-white'>{$array['subject']}</h3>
                      <h4 class='text-center mx-auto d-block text-white'>{$array['class']}</h4>
                      <img src='{$array['image']}' class='img-fluid mx-auto d-block border border-5 rounded p-1 bg-danger' {$array['subject']}'>
                      <br>
                      <p class='text-center border border-bottem border-5 rounded p-3 bg-secondary text-white mx-auto d-block '>{$array['containment']}</p>
                      <p class='text-center border border-bottem border-5 rounded p-3 bg-secondary text-white mx-auto d-block '>{$array['description']}</p>
                      <p>
                      
                      <div>
                       <a href='{$update}' class='btn btn-warning text-center'>Update</a>
                       <a href='{$delete}' class='btn btn-danger text-center'>Delete</a>
                      </div>
                      </p>
                    </div>
                    
                    ";
                }
                else
                  {
                    echo "<p>no record found</p>";
                  }
            }
            
            
            //record deletion
            if(isset($_GET['delete']))
            {
                $deleteid = $_GET['delete'];
                $delete = $connection->prepare("delete from scp where id=?");
                $delete->bind_param("i", $deleteid);
                
                if($delete->execute())
                {
                    echo "<div'>record deleted</div>";
                }
                else
                {
                    echo "<div'>error: {$delete->error}</div>";
                }
            }
                
                
        ?>      
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
  </html>