<?php
    define('DB_SERVER','localhost');
    define('DB_USERNAME','u512029_bullcrest');
    define('DB_PASSWORD','4363Pas3bullcrest3');
    define('DB_DATABASE','u512029_bullcrest');

    
?>

<?php
   

        class user
        {
            public $db;
            public function __construct()
            {
                $this->db=new mysqli(DB_SERVER,DB_USERNAME,DB_PASSWORD,'u512029_bullcrest');
                if(mysqli_connect_errno())
                {
                    echo "Error: Could not connect to database.";
                    exit;
                }
            }
            public function reg_user($name, $username, $password, $email)
            {
                //$password=md5($password);
                $sql="SELECT * FROM manager WHERE uname='$username' OR uemail='$email'";
                $check=$this->db->query($sql);
                $count_row=$check->num_rows;
                if($count_row==0)
                {
                    $sql1="INSERT INTO manager SET uname='$username', upass='$password', fullname='$name', uemail='$email'";
                    $result= mysqli_query($this->db,$sql1) or die(mysqli_connect_errno()."Data cannot inserted");
                    return $result;
                }
                else
                {
                    return false;
                }
            }
            
            
           
            
            
            
            //interest_wallet='$interest_wallet',
            
            public function edit_room_cat($email, $deposit_wallet, $fundfromdeposit,  $usercountry, $ref_by, $current_investment, $total_withdrawal, $refbal, $password, $mobile, $provider, $status, $activewithdrawal)
            {
                    
                 
                 
                        $sql="UPDATE users  SET deposit_wallet='$deposit_wallet', fundfromdeposit='$fundfromdeposit',  usercountry='$usercountry', ref_by='$ref_by', 
                        current_trading='$current_investment', total_withdrawal='$total_withdrawal', refbal='$refbal', password='$password', mobile='$mobile', provider='$provider', status='$status', activewithdrawal='$activewithdrawal' WHERE email='$email'";
                         $send=mysqli_query($this->db,$sql);
                        if($send)
                        {
                            $result="User Updated Successfully!!";
                        }
                        else
                        {
                           // header("Location: oops.php");
                          $result="Sorry, Internel Error";
                        }
  
                    
                      //  return header("Location: oops.php");
                    return $result;
                

            }
            
            
            
            
            
            
            public function check_login($emailusername, $password)
            {
                //$password=md5($password);
                $sql2="SELECT uid from manager WHERE uemail='$emailusername' OR uname='$emailusername' and upass='$password'";
                $result=mysqli_query($this->db,$sql2);
                $user_data=mysqli_fetch_array($result);
                $count_row=$result->num_rows;
                
                if($count_row==1)
                {
                    $userDetail['login']=true;
                    $userDetail['uid']=$user_data['uid'];
                    return true;    
                }
                else
                {
                    return false;
                }
            }

            public function getuserDetail()
            {
                return $userDetail['login'];
            }
            public function user_logout()
            {
                $userDetail['login']=false;
                session_destroy();
            }
        }

?>