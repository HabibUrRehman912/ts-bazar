<?php
include 'database/config.php';
// Set the content type to application/json
header('Content-Type: application/json');

// Get the parameters from the query string
$userName = isset($_GET['userName']) ? $_GET['userName'] : 'userName parameter is missing';
$macAddress = isset($_GET['macAddress']) ? $_GET['macAddress'] : 'macAddress parameter is missing';
 
     
    $log = "";
    $user_namefor = strtoupper($userName);
    $log  .= '\n username : '.$user_namefor;
    $queryfor = "SELECT * FROM `u203607521_spacextsDb`.`details` WHERE `user_id`= '$user_namefor'";
    $stmntfor = $conn->prepare($queryfor);
    $stmntfor->execute();
    $countfor = $stmntfor->rowCount();
    if ($countfor > 0) {
        $userfor = $stmntfor->fetch(PDO::FETCH_ASSOC);
        $activatefor = $userfor['status'];
    }
     
    $log  .= '\n countfor : '.$countfor;
   
    if($activatefor == 1){
         $unpaidtext = "APKA ADMIN PAYMENT DUE HEIN, APNE SELLER SE CONTACT KRE!";
    } else {
         $unpaidtext = "Reset Your ID, Thank You";
    }
    
    $log  .= '\n activator : '.$activatefor;
    $result = [
    	'success' => false,
	    'message' => 'Invalid Key!',
    	'leftDays' => 0,
    	'tokens' => null,
    	'appVersion' => null,
    	'ipList' => null,
    	'ShortMessage' => 'Invalid Key!',
    	'News' => null,
    	'KeyType' => null,
    	'PaidStatus' => 'Unpaid',
    	'logs' => $log,
    ];
    
    $user_name = $userName;
    $query = "SELECT id, user_id, mac, expiry_date,isPaid FROM `u203607521_spacextsDb`.`details` WHERE `user_id`= '$user_name'";
    $stmnt = $conn->prepare($query);
    $stmnt->execute();
    $count = $stmnt->rowCount();
    
    if ($count > 0) {
        $user = $stmnt->fetch(PDO::FETCH_ASSOC);
        $activate = $userfor['activated'];

        if ($activate == 1) {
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
                'DllVersion' => urlencode("https://WWE  og.in/Update/IRCommDLL.dll"),
                'ChromeDriver' => '2222',
                'SaltKey' => '3333',
                'ChromeVersion' => '4444'
            ];
         } else {
            $authMAC = true;
            $user_id = $user['id'];
            $today = date('Y-m-d H:i:s');
            if (empty($user["mac"]) || $user["mac"] == "not_registered") {
                $mac = $macAddress;
                $query = "UPDATE `u203607521_spacextsDb`.`details` SET `mac` = '$mac' WHERE `id` = '$user_id'";
                $stmnt = $conn->prepare($query);
                $stmnt->execute();
            } else if (($user["mac"] != $macAddress) || ($user['expiry_date'] < $today)) {
                
                $result = [
                    'success' => false,
                    'message' => 'Key is already registered on another system, please reset your key.',
                    'leftDays' => 0,
                    'tokens' => null,
                    'appVersion' => null,
                    'ipList' => null,
                    'News' => null,
                    'KeyType' => null,
                    'PaidStatus' => 'Unpaid',
                    'MAC' => $user["mac"],
                ]; 
                exit(json_encode($result));
            }
            
            $expireDateTime = new DateTime($user['expiry_date']);
            $todayDateTime = new DateTime($today);
            $interval = ($todayDateTime->diff($expireDateTime)); 
            $expiry_date = $user["expiry_date"];
            $timemodified1 = date('Y-m-d H:i:s', strtotime($expiry_date));
            $day_left = strtotime(date('Y-m-d h:i:sa'));
            $days = ceil((strtotime($timemodified1) - $day_left) / 60 / 60 / 24);
            $isPaid = $user['isPaid'];
            
            $stmntsllr = "SELECT `detusr_ip`,`detusr_port`,`detusr_pass`,`detusr_name` FROM `u203607521_spacextsDb`.`detailsip` WHERE `detusr_key` = '$user_name'";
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
               
            $stmntnews = "SELECT `news` FROM `u203607521_spacextsDb`.`news` WHERE `role` = 'appnews'";
            $resultnews = $conn->prepare($stmntnews);
            $resultnews -> execute();
            $usermulnews = $resultnews->fetch(PDO::FETCH_ASSOC);
            $adminnews = $usermulnews['news'];

            $smssoft = 'Welcome  To Mirchi

            MIRCHI FULL UPDATE KAR DIYA GAYA HAI (AB MARKET K SABHI SOFTWARE SE FAST AAPNA MIRCHI CHALEGA ) 
            
            MIRCHI ME AAJ UPDATE DIYA GAYA HAI APP FAST AND WEB LOGIN SYSTEM DIYA GYA HAI 
            
            SOFTWARE ME KAFI UPDATE DIYA JAYEGA AUR ABHI JITNA CHAL RAHA HAI UNSE KAHI JAYDA FAST KIYA JAYEGA 
            
            AAP LOG MIRCHI SOFTWARE SE BIANDAS BOOKING KIGYE SEASON KA NO-1 SOFTWARE MIRCHI HAI 
            
            BUY ONE GET ONE FREE KA OFFER V ABHI CHAL RAHA HAI YE OFFER 25 NOVEBAR TAK HI CHALEGA 
            
            USER ALERT ;- CHUTIYE SELLER SE DUR RAHIYE CRAKE ORIGINAL K CHAKKAR ME NAA PARE 
            
            Q KI ORIGINAL CRAKE AAPKE PARIBAAR NHI CHALATA HAI AAPKA TICKET BOOKING PARIWAAR CHALATA HAI ISHLIYE 
            
            JISME ACHA BOOKING HO WO SOFTWARE BUY KARE AAP SABHI K SUPPORT ME (MIRCHI TEAM ALWAYS AVAVIVAL )';
            
            $txt = 'Dear User :- WELCOME TO MIRCHI , ####';
            // $result = '{"success":true,"message":"null","code":200,"leftDays":28,"appVersion":"2046.0.0.0||h#67nhgdft||ON||ON||2022.0.6.9","ipList":"","ShortMessage":"WELCOME TO ALEXA_X @@ALEXA_X USERS KRIPYA DHAYAN SE FOLLOW KAREIN @@AGAR AAP 50 LOGINS KAR CHUKE HAIN TO NEXT ATTEMPT RUK KE KAREN @@WEB2 AUR APP ALAG ALAG SAMAY PAR LOGIN KAREN (LAGBHAG 1 MIN KA ANTAR) @@BANK WORKING APPS HDFC DC BHIMUPI MANUWAL SBI BHIM BYPASS FREECHARGE@@\n@@JINSKA PHONEPAY REQWEST NAHI AATA O LOG GOOGLEPAY UPI LAGA LE AAP KA USSE V TICKET BANEGA @@WEB ALL BANK WORKING @@TURANT TEAM KO SEND KARE VIDEO @APP WORKING @TEAM ALEXA_X","KeyType":"monthly","paid":"Paid","SellerId":"ADMIN_SELLER","edata":"dRw9NQ+cXhuPGLWLrk91\/PtLjLBxP0NhGawJpnA1B25Agwaivk57wp2HRFMa9FpVFNa\/y0mio4\/OHulIqmyyzdXqFOeT4Ez9EI8DW+SFjjj++DMD65yj9MiswV8J7XrTPAgKtm4eQtHvx3yv\/rilac5\/egcPSM2sbtbjQfaj\/BHGcLnwHngS5HRvTfpberYkRvImm8hrFY51\/dhEfIx7ow==","sdata":"0","adata":"0","SuperSeller":"ADMIN_SUPER","Admin":"ADMIN_MINI","pass":"CUaybXin","BatchNo":"xCOucxfvWA76P90t9Sy+9w==","notifications":[]}';
            // $result = json_decode($result);
            
            $result = [
                'success' => true,
                'message' => 'null',
                'leftDays' => $days,
                'tokens' => null,
                'appVersion' => "1.0.0.0",
                'ipList' => implode("|--|", $ipList),
                'ShortMessage' => $adminnews,
                'News' => null,
                'KeyType' => 'monthly',
                'PaidStatus' => $isPaid,
                'paid' => ($isPaid==1?"Paid":"Unpaid"),
                'DllVersion' => urlencode("https://WWEog.in/Update/IRCommDLL.dll"),
                'ChromeDriver' => '2222',
                'SaltKey' => '3333',
                'ChromeVersion' => '4444',
                'edata' => '0', 
                'sdata' => '0', 
                'adata' => '0', 
                'pass' => 'j0pLNQo9', 
                'BatchNo' => 'sqHyOcJEjXtSxRnOusE5Bw=='
                
            ];
        }
    }
        
echo json_encode($result);
