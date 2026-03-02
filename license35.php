<?php
    include 'database/config.php';
    
    $user_namefor =  $_REQUEST['userName'];
    $queryfor = "SELECT * FROM `u203607521_pro1`.`details` WHERE `user_id`= '$user_namefor'";
    $stmntfor = $conn->prepare($queryfor);
    $stmntfor->execute();
    $countfor = $stmntfor->rowCount();
    if ($countfor > 0) {
        $userfor = $stmntfor->fetch(PDO::FETCH_ASSOC);
        $activatefor = $userfor['status'];
    }
    
    
    if($activatefor == 1){
         $unpaidtext = "APKA ADMIN PAYMENT DUE HEIN, APNE SELLER SE CONTACT KRE!";
      }
      else{
          $unpaidtext = "Reset Your ID, Thank You";
      }

    $result = [
    	'success' => false,
    	'message' =>null ,
    	'leftDays' => 0,
    	'tokens' => null,
    	'appVersion' => null,
    	'ipList' => null,
    	'ShortMessage' => 'Invalid Key!',
    	'News' => null,
    	'KeyType' => null,
    	'PaidStatus' =>'Unpaid'
    ];
    
    $user_name =  $_REQUEST['userName'];
    $query = "SELECT id as sn, user_id, mac, expiry_date,isPaid FROM `u203607521_pro1`.`details` WHERE `user_id`= '$user_name'";
    $stmnt = $conn->prepare($query);
    $stmnt->execute();
    $count = $stmnt->rowCount();
    if ($count > 0) {
        $user = $stmnt->fetch(PDO::FETCH_ASSOC);
        $activate = $userfor['activated'];

        if($activate == 1){
            $unpaidtext = "APKA ADMIN PAYMENT DUE HEIN, APNE SELLER SE CONTACT KRE!";
            $result = [
                'success' => false,
                'message' => $unpaidtext,
                'leftDays' => 0,
                'tokens' => null,
                'appVersion' => "2022.9.27.866",
                'ipList' => null,
                'ShortMessage' => null,
                'News' => null,
                'KeyType' => 'monthly',
                'PaidStatus' => 'Unpaid',
                'DllVersion' => urlencode("https://SPACE-X PRO  og.in/Update/IRCommDLL.dll"),
                'ChromeDriver' => '2222',
                'SaltKey' => '3333',
                'ChromeVersion' => '4444',
                'Salt' => 'SayedIdrees'
            ];
                   
         }
         else {
            $authMAC =true;
            $user_id = $user['sn'];
            $today = date('Y-m-d H:i:s');
            if (empty($user["mac"]) || $user["mac"] == "not_registered") {
                $mac = $_REQUEST['macAddress'];
                $query = "UPDATE `u203607521_pro1`.`details` SET `mac` = '$mac' WHERE `sn` = '$user_id'";
                $stmnt = $conn->prepare($query);
                $stmnt->execute();
            } else if (($user["mac"] != $_REQUEST['macAddress']) || ($user['expiry_date'] < $today)) {
                
                 $result = [
              	'success' => false,
            	'ShortMessage' =>'Key is already registered on another system, please reset your key.' ,
            	'leftDays' => 0,
            	'tokens' => null,
            	'appVersion' => null,
            	'ipList' => null,
            	'message' => null,
            	'News' => null,
            	'KeyType' => null,
            	'PaidStatus' =>'Unpaid'
            ]; 
                exit(json_encode($result));
            }
            
            $isPaid  = $user['isPaid']; 
            
            $expireDateTime = new DateTime($user['expiry_date']);
            $todayDateTime = new DateTime($today);
            $interval = ($todayDateTime->diff($expireDateTime));
                $expiry_date = $user["expiry_date"];
              $timemodified1 = date('Y-m-d H:i:s', strtotime($expiry_date));
              $day_left = strtotime(date('Y-m-d h:i:sa'));
              $days = ceil((strtotime($timemodified1) - $day_left) / 60 / 60 / 24); 
           
            $stmntsllr =  "SELECT `detusr_ip`,`detusr_port`,`detusr_pass`,`detusr_name` FROM `u203607521_pro1`.`detailsip` WHERE `detusr_key` = '$user_name'";
            $resultsllr = $conn->prepare($stmntsllr);
            $resultsllr -> execute();
            
            $ipList = [];
            while ($usermulfield = $resultsllr->fetch(PDO::FETCH_ASSOC)) {
                $usrIP = $usermulfield['detusr_ip'];
                $usrport = $usermulfield['detusr_port'];
                $usrpass = $usermulfield['detusr_pass'];
                $usrnicknme = $usermulfield['detusr_name']; 
                
                array_push($ipList, "$usrIP||$usrport||$usrnicknme||$usrpass");
            }
         
            $stmntnews =  "SELECT `news` FROM `u203607521_pro1`.`soft_news` WHERE `no` = '1'";
            $resultnews = $conn->prepare($stmntnews);
            $resultnews -> execute();
            $usermulnews = $resultnews->fetch(PDO::FETCH_ASSOC);
            $adminnews = $usermulnews['news'];
            
             $smssoft = ''; 
            
            //echo $adminnews;
            $txt =' , ####';
            $result = [
                'success' => true,
                'message' => 'null',
                'leftDays' => $days, #intval($interval->format('%a')),
                'tokens' => null,
                'appVersion' => "2022.9.27.866",
                'ipList' => implode("|--|", $ipList),
                'ShortMessage' => $smssoft,
                'News' => null,
                'KeyType' => 'monthly',
                'PaidStatus' => $isPaid,
                'DllVersion' => urlencode("https://SPACE-X PRO  og.in/Update/IRCommDLL.dll"),
                'ChromeDriver' => '2222',
                'SaltKey' => '3333',
                'ChromeVersion' => '4444',
                'Salt'=>'SayedIdrees'
            ];
            
        }
    }

echo json_encode($result);