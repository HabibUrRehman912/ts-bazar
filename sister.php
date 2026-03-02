<?php
    
     function getString($conn,$sql,$Column)
    {
        
        $string="";
        
        $result = "";
         
        if (mysqli_query($conn, $sql)) {
             $result = $conn->query($sql);
        } 
        
        if ($result->num_rows > 0) {
            // output data of each row
            while($row = $result->fetch_assoc()) {
                $string =  $row[$Column];
            }
        } else {
            $string = "null";
        }
        
    
        return $string;
    }
      
    function executeSQL($conn,$sql)
    {
       
       if (mysqli_query($conn, $sql)) {
              
        }else 
        {
            //echo "Error Execute SQL" . "<br>" . $sql;
            echo "Error in Server/SqlAssstan2.php/ExecuteSQL SQL : " .$sql ;
        }
    }
    
     function verifyInjection($conn,$string)
    {
       
       $data = '"'.$conn->real_escape_string($string).'"';
      
       return $data;
    }
    


?>