<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    class Database{
        public $con = '';
        public function __construct(){
            $this->con = new PDO("mysql:host=localhost;dbname=project","root","");
            // session_start();
        }

        public function loginUser($data){
            $query = $this->con->prepare("SELECT user_id,name,email,password,is_admin from user1 where email=? and password=?");
            $query->execute([$data['email'],$data['password']]);
            $user = $query->fetch(PDO::FETCH_ASSOC);
        
            if($user){
                if($data['password'] == $user['password']){
                    $_SESSION['user'] = $user;
                    return  true ;
                }
            }
            else{
                $_SESSION['user'] = null;
                return false;
            }

        }
        
        public function createrecord($data){
            $query = $this->con->prepare("INSERT INTO user1(name,email,password,city)VALUES(?,?,?,?)");
            $query->execute([$data['name'],$data['email'],$data['password'],$data['city']]);
            $user_id = $this->con->lastInsertId(); 
            return $user_id;
        }

        public function getData(){
            $query = $this->con->prepare("SELECT * from subscriptions");
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }
        
        public function createSubscription($post){
            $user_id = $_SESSION['user_id'];
            $start_date = date('Y-m-d');

            // Example: 30 days plan
            $expiry_date = date('Y-m-d', strtotime('+30 days'));
            $this->con->prepare("
                UPDATE sub_status SET status='expired' WHERE user_id=?
            ")->execute([$user_id]);

            $status = ($post['package_id'] == 1) ? 'active' : 'pending';

            $query = $this->con->prepare("INSERT INTO sub_status(user_id, sub_id, status,start_date,expiry_date)VALUES(?,?,?,?,?)");

            $query->execute([$user_id, $post['package_id'], $status,$start_date,$expiry_date]);

            return true;
        }

        public function updateStatus($post){
            $user_id = $_SESSION['user_id'];
            $query = $this->con->prepare("UPDATE sub_status SET status='active' WHERE user_id=? AND sub_id=? ORDER BY id DESC LIMIT 1");
            $query->execute([$user_id,$post['subscriber_id']]);
            return true;
        }

        public function checkSubscriptionTime(){
            $user_id = $_SESSION['user_id'];
            $query = $this->con->prepare("SELECT id, status, expiry_date FROM sub_status WHERE user_id = ? ORDER BY id DESC LIMIT 1");
            $query->execute([$user_id]);
            $data = $query->fetch(PDO::FETCH_ASSOC);
            if(!$data){
                return ['status' => 'none'];
            }
            $today = date('Y-m-d');

            if($today > $data['expiry_date'] && $data['status'] !== 'expired'){
                $this->con->prepare("UPDATE sub_status SET status='expired' WHERE id=?")->execute([$data['id']]);
                $data['status'] = 'expired';
            }

            return $data;
        }

        public function checkSubscriptionPack(){
            $query = $this->con->prepare("SELECT sub_id from sub_status where user_id=? AND status='active'" );
            $user_id = $_SESSION['user_id']; 
            $query->execute([$user_id]);
            $sub_id =  $query->fetch(PDO::FETCH_ASSOC);
            $id = $sub_id['sub_id'];

            $query = $this->con->prepare('SELECT invoices from subscriptions where sub_id=?');
            $query->execute([$id]);
            
            $invoice_limit= $query->fetch(PDO::FETCH_ASSOC);
            $limit = (int)$invoice_limit['invoices'];
            return $limit;
        }

        public function createInvoice($data){
            $user_id = $_SESSION['user_id']; 

            $query = $this->con->prepare("INSERT INTO invoice(user_id,company_name,company_address,company_email,company_gst,company_phone,customer_name,customer_phone,customer_email,customer_address,client_id,company_id)VALUES(?,?,?,?,?,?,?,?,?,?,?,?)");
            $query->execute([$user_id,$data['company_name'],$data['company_address'],$data['company_email'],$data['company_gst'],$data['company_phone'],$data['customer_name'],$data['customer_phone'],$data['customer_email'],$data['customer_address'],$data['client_id'],$data['company_id']]);    

            $invoice_id =  $this->con->lastInsertId();  

            $total_tax = 0;
            $total_amount = 0;


            foreach($data['description'] as $k => $value){
                $description = $data['description'][$k];
                $hsn = $data['hsn_code'][$k];
                $qty = $data['qty'][$k];    
                $units = $data['units'][$k];
                $unit_price = $data['unit_price'][$k];
                $cgst = $data['cgst'][$k];
                $sgst = $data['sgst'][$k];

                $item_total = $qty * $unit_price;

                $cgst_amount = $item_total * ($cgst / 100);
                $sgst_amount = $item_total * ($sgst / 100);

                $item_tax = $cgst_amount + $sgst_amount;
                $final_item_amount = $item_total + $item_tax;

                $total_tax += $item_tax;
                $total_amount += $final_item_amount;

                $query = $this->con->prepare("INSERT INTO invoice_items(invoice_id,description,hsn_code,qty,units,unit_price,cgst,sgst)VALUES(?,?,?,?,?,?,?,?)");
                $query->execute([$invoice_id, $description,$hsn,$qty,$units,$unit_price,$cgst,$sgst]);

            }
            
            $query =  $this->con->prepare("UPDATE invoice set total_tax = ?,total_amount=? where invoice_id=?");
            $query->execute([$total_tax,$total_amount,$invoice_id]);
            
            $updateCount = $this->con->prepare("UPDATE sub_status SET invoice_count = invoice_count + 1 WHERE user_id = ? and status='active' ORDER BY id DESC LIMIT 1 ");
            $updateCount->execute([$user_id]);
            return $invoice_id;


            
        }

        public function checkSubscription(){
            $user_id = $_SESSION['user_id'];
            // Get latest active subscription
            $query = $this->con->prepare(" SELECT sub_id, invoice_count, start_date, expiry_date FROM sub_status WHERE user_id=? AND status='active' ORDER BY id DESC LIMIT 1 ");
            $query->execute([$user_id]);
            $sub = $query->fetch(PDO::FETCH_ASSOC);
            if(!$sub){
                return false; 
            }
            $today = date('Y-m-d');
            if($today > $sub['expiry_date']){
                return false;
            }

            $query = $this->con->prepare("SELECT invoices FROM subscriptions WHERE sub_id=?");
            $query->execute([$sub['sub_id']]);
            $plan = $query->fetch(PDO::FETCH_ASSOC);

            $limit = (int)$plan['invoices'];
            $used  = (int)$sub['invoice_count'];

            return $used < $limit;
        }

        public function getInvoiceData($id){
            $query = $this->con->prepare('SELECT * from invoice where invoice_id=?');
            $query->execute([$id]);
            $invoice = $query->fetch(PDO::FETCH_ASSOC);

            $query = $this->con->prepare('SELECT * from invoice_items where invoice_id=?');
            $query->execute([$id]);
            $items = $query->fetchAll(PDO::FETCH_ASSOC);

            return [
            'invoice' => $invoice,
            'items'   => $items
            ];
        }

        
        
        // public function createSubscription($post){
        //     $query = $this->con->prepare('INSERT INTO sub_status(user_id,sub_id,status)VALUES(?,?,?)');
        //     $user_id = $_SESSION['user_id']; 
        //     if($post['package_id'] != 1){
        //         $query->execute([$user_id,$post['package_id'],'pending']);
        //         }
        //         else{
        //         $query->execute([$user_id,$post['package_id'],'active']);
        //     }
        //     return true;
            
        // }

        // public function updateStatus($post){
        //     $query = $this->con->prepare('UPDATE sub_status set status=? where user_id=? and sub_id=?');
        //     $user_id = $_SESSION['user_id']; 
        //     $query->execute(['active',$user_id,$post['subscriber_id']]);
        //     return true;


        // }


    
        public function createClient($data){
            $query = $this->con->prepare("INSERT INTO clients(name,phone,email,address,pincode,gst,user_id)VALUES(?,?,?,?,?,?,?)");
            $user_id = $_SESSION['user_id']; 
            $query->execute([$data['name'],$data['phone'],$data['email'],$data['address'],$data['pincode'],$data['gst'],$user_id]);
            return true;
        }

        public function displayClients(){
            $query = $this->con->prepare("SELECT * FROM clients where user_id=?");
            $user_id = $_SESSION['user_id']; 
            $query->execute([$user_id]);
            return $query->fetchAll(PDO::FETCH_ASSOC);

        }
    
        public function deleteClient($id){
            $query = $this->con->prepare("DELETE FROM clients where client_id=?");
            $query->execute([$id]);
            return true;
        }

        public function clientDetails($clientId){
            $query = $this->con->prepare("SELECT * FROM clients where client_id=?");
            $query->execute([$clientId]);
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        
        public function updateClient($data,$id){
            $query = $this->con->prepare("UPDATE clients set name =?,phone= ?,email =?,address=?,pincode=?,gst=? where client_id=? ");
            $query->execute([$data['name'],$data['phone'],$data['email'],$data['address'],$data['pincode'],$data['gst'],$id]);
            return true;
        }

        public function totalClients(){
            $query = $this->con->prepare("SELECT * FROM clients where user_id=?");
            $user_id = $_SESSION['user_id']; 
            $query->execute([$user_id]);
            $total = $query->rowCount();
            return $total;

        }

        public function totalInvoices(){
        $user_id = $_SESSION['user_id'];
        $query = $this->con->prepare("SELECT * FROM invoice WHERE user_id=?");
        $query->execute([$user_id]);
        // $result = $query->fetch(PDO::FETCH_ASSOC);
        $total =  $query->rowCount();
        return $total;
    }

        public function monthInvoices(){
            $user_id = $_SESSION['user_id']; 
            $query = $this->con->prepare("SELECT start_date, expiry_date  FROM sub_status WHERE user_id=? AND status='active' ORDER BY id DESC LIMIT 1");
            $query->execute([$user_id]);
            $sub = $query->fetch(PDO::FETCH_ASSOC);

            $userInvoices = $this->con->prepare("SELECT *FROM invoice WHERE user_id=? AND DATE(created_at) BETWEEN ? AND ?");
            $userInvoices->execute([$user_id,$sub['start_date'],$sub['expiry_date']]);
            return $userInvoices->rowCount();
        }

        public function todayInvoices(){
            $userInvoices = $this->con->prepare("SELECT * FROM invoice WHERE user_id=? AND date(created_at)=?");
            $user_id = $_SESSION['user_id']; 
            $current_date = date('Y-m-d');
            $userInvoices->execute([$user_id,$current_date]);
            $total = $userInvoices->rowCount();
            $data = $userInvoices->fetchAll(PDO::FETCH_ASSOC);

            return [
                'total'=> $total,
                'invoice'=> $data
            ];
        }
        public function getUserInvoiceData(){
            $query = $this->con->prepare('SELECT * from invoice where user_id=?');
            $user_id = $_SESSION['user_id']; 
            $query->execute([$user_id]);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }



        public function getUserData(){
            $query = $this->con->prepare('SELECT * from user1');
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        public function deleteUserData($id){
            $query = $this->con->prepare('DELETE from user1 where user_id=?');
            $query->execute([$id]);
            return true;
        }

        public function subscriptionPage() {
        $query = $this->con->prepare("
            SELECT s.*, u.name AS user_name, p.name AS package_name
            FROM sub_status s
            LEFT JOIN user1 u ON s.user_id = u.user_id
            LEFT JOIN subscriptions p ON s.sub_id = p.sub_id
        ");
        $query->execute();
        $data = $query->fetchAll(PDO::FETCH_ASSOC);

        return $data;
    }
        
        public function invoicesData(){
            $query = $this->con->prepare("SELECT * from invoice");
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        public function deleteInvoicesData($id){

            $query = $this->con->prepare("DELETE FROM invoice_items WHERE invoice_id=?");
            $query->execute([$id]);

            $query = $this->con->prepare("DELETE FROM invoice WHERE invoice_id=?");
            $query->execute([$id]);

            return true;
        }

        public function displayClientDetails(){
            $query = $this->con->prepare("SELECT * from clients");
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        public function subscriptionUsageData(){
            $query = $this->con->prepare("SELECT * from sub_staus");
            $query->execute();
            $data =  $query->fetchAll(PDO::FETCH_ASSOC);
        }

        public function hotClients(){

        $user_id = $_SESSION['user_id'];

        $query = $this->con->prepare("
            SELECT c.client_id, c.name, COUNT(i.invoice_id) AS total_invoices
            FROM invoice i
            JOIN clients c ON i.client_id = c.client_id
            WHERE i.user_id = ?
            GROUP BY i.client_id
            ORDER BY total_invoices DESC
            LIMIT 5
        ");

        $query->execute([$user_id]);

        return $query->fetchAll(PDO::FETCH_ASSOC);
        }


    //    public function checkSubscriptionTime(){
    //     $user_id = $_SESSION['user_id'];
    //     $query = $this->con->prepare("SELECT DATE(created_at) AS curr_date,DATE_ADD(DATE(created_at), INTERVAL 1 MONTH) AS last_date,status FROM sub_status WHERE user_id = ?");
    //     $query->execute([$user_id]);
    //     $result = $query->fetch(PDO::FETCH_ASSOC);
    //     return $result;
    //     }

        public function createCompany($data){
            $query = $this->con->prepare("INSERT INTO company(name,email,phone,address,gst,pincode,user_id)VALUES(?,?,?,?,?,?,?)");
            $user_id = $_SESSION['user_id'];
            $query->execute([ $data['name'],$data['email'],$data['phone'],$data['address'],$data['gst'],$data['pincode'], $user_id]);
            return true;
        }

        public function displayCompanies(){
            $query = $this->con->prepare("SELECT * FROM company WHERE user_id=?");
            $user_id = $_SESSION['user_id'];

            $query->execute([$user_id]);
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        public function companyDetails($companyId){
            $query = $this->con->prepare("SELECT * FROM company WHERE company_id=?");
            $query->execute([$companyId]);

            return $query->fetch(PDO::FETCH_ASSOC);
        }

        public function updateCompany($data, $id){
            $query = $this->con->prepare("
                UPDATE company 
                SET name=?, email=?, phone=?, address=?, gst=? 
                WHERE company_id=?
            ");

            $query->execute([
                $data['name'],
                $data['email'],
                $data['phone'],
                $data['address'],
                $data['gst'],
                $id
            ]);

            return true;
        }

        public function deleteCompany($id){
            $query = $this->con->prepare("DELETE FROM company WHERE company_id=?");
            $query->execute([$id]);

            return true;
        }
    }   
