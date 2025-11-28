<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\OtpModel;
use App\Models\UserModel;

//* https://api.dicebear.com/5.x/initials/svg?seed=${f}   that use take first later of name


class Auth extends BaseController{

    //!SIGNUP CONTROLLER
    //* $route->get("signup","Auth::signup")
    public function signup(){
        try {
            if($this->request->getMethod()==='GET'){
                return view('auth/signup');
            }
            if($this->request->getMethod()==='POST'){
                $userData=$this->request->getJSON(true);
                $rules=[
                    'name'=>'required|min_length[3]',
                    'email'=>'required|valid_email|is_unique[users.email]',
                    'password'=>'required',
                ];
            }
            if(!$this->validateData($userData,$rules)){
                log_message('error','user data validation fail ');
                 return $this->response->setStatusCode(400)->setJSON([
                    'message'=>'user data validation fail',
                    'status'=>0,
                 ]);
            }
            $firstLetter = strtoupper(substr($userData['name'], 0, 1));
            $userModel=new UserModel();
            
            $savedUser=$userModel->insert([
                'name'=>$userData['name'],
                'email'=>$userData['email'],
                'password'=>password_hash($userData['password'],PASSWORD_DEFAULT),
                'img_url'=>'https://api.dicebear.com/5.x/initials/svg?seed=' . $firstLetter,

            ]);
            if(!$savedUser){
                log_message('error','user not save in db error');
                return $this->response->setStatusCode(400)->setJSON([
                    'message'=>'Db problem during save user in db',
                    'status'=>0,
                ]);
            };
            $session=\Config\Services::session();
            $session->set('user_id', $savedUser);

            log_activity('signup success',' user account create succefully');
            log_message('info','user create succefully');
              return $this->response->setStatusCode(200)->setJSON([
                'message'=>'account create succefully',
                'status'=>1,
                'redirect'=>site_url('login'),
              ]);
        } catch (\Throwable $th) {
            log_message('error','signup api fail '. print_r($th->getMessage()));
            return $this->response->setStatusCode(500)->setJSON([
                'message'=>'singup api fail',
                'ststus'=>0,
            ]);
        }
    }
         
    //* $route->get("login","Auth::signup")
    //!LOGIN CONTROLLER
    public function login(){
        try {
            if($this->request->getMethod()==='GET'){
              return view('auth/login');
            }
            if($this->request->getMethod()==='POST'){
                $userData=$this->request->getJSON(true);
                if(!isset($userData['email'])||!isset($userData['password'])){
                    log_message('error','missing user data in login api');
                    return $this->response->setStatusCode(400)->setJSON([
                        'message'=>'data missing in login api',
                        'status'=>0,
                    ]);
                };
                $userModel=new UserModel();
                $findUser=$userModel->where('email',$userData['email'])->first();
                 if (!$findUser || !password_verify($userData['password'], $findUser['password'])) {
                   log_message('error', 'invalid user');

                  return $this->response->setStatusCode(400)->setJSON([
                  'message'  => 'Invalid user, go for login',
                   'status'   => 0,
                   'redirect' => site_url('signup'),
                     ]);
                    }
                    $session=\Config\Services::session();
                    $session->set('user_id',$findUser['id']);
                    $session->set('name',$findUser['name']);
                    $session->set('img_url',$findUser['img_url']);
                    $session->set('isLogin',true);   
                    log_activity('login success','user login succefully');
                    log_message('info','user login succefully');
                     return $this->response->setStatusCode(200)->setJSON([
                        'message'=>'login succefully',
                        'status'=>1,
                        'redirect'=>site_url('dashboard'),//this is name of route of index not name of view
                     ]);
         }    
        } catch (\Throwable $th) {
            log_message('error','login api fail '.print_r($th->getMessage()));
             return $this->response->setStatusCode(200)->setJSON([
                        'message'=>'login api fail',
                        'status'=>0,
                     ]);
        }
    }
     
    // ! FORGET PASSWORD

    //**$route->match(['GET','POST'],'forgetpassword','User\Auth::forgetPassword') */ 
//    public function forgetPassword()
// {
//     try {
//         if ($this->request->getMethod() === 'GET') {
//             return view('auth/otpEmail');   // email enter view show
//         }

//         if ($this->request->getMethod() === 'POST') {
//             $userEmail = $this->request->getVar('email');

//             if (!$userEmail) {
//                 return redirect()->back()->with('message','Please Provide Email');
//             }

//             if (!$this->validate(['email' => 'required|valid_email'])) {
//                 return redirect()->back()->with('message','Invalid Email');
//             }

//             $userModel = new UserModel();
//             $verifyEmail = $userModel->where('email', $userEmail)->first();
//             if (!$verifyEmail) {
//                 log_message('error','Invalid user');
//                 return redirect()->back()->with('message','Invalid user');
//             }

//             $otpModel = new OtpModel();
//             $otpModel->where('email', $userEmail)->delete();

//             $otp = rand(100000, 999999);
//             $expiresAt = date('Y-m-d H:i:s', strtotime('+5 minutes'));
//             $otpModel->insert([
//                 'email' => $userEmail,
//                 'otp' => $otp,
//                 'expires_at' => $expiresAt,
//             ]);

//             $email = \Config\Services::email();

//             $email->setTo($userEmail);
//             $email->setSubject('Your OTP for Password Reset');
//             $email->setMailType('html');      // ⭐ required
//             $email->setNewline("\r\n");       // ⭐ required
//             $email->setCRLF("\r\n");          // ⭐ required

//            $email->setMessage("
//            Hello, <br><br>
//            Your OTP for password reset is: <b>$otp</b><br>
//            It will expire in 5 minutes.<br><br>
//            Thanks,<br>
//             Todo App
//             ");

//             if ($email->send()) {
//                 session()->set('email',$userEmail);
//                 return view('auth/otp',['message'=>'Otp send Succefully']);
//             } else {
//                 log_message('error', 'Email failed: ' . $email->printDebugger());
//                 return redirect()->back()->with('message', 'Failed to send OTP. Try again.');
//             }
//         }

//     } catch (\Throwable $th) {
//         log_message('error','Forget password API fail: '.$th->getMessage());
//         return redirect()->back()->with('message','Forget password API failed');
//     }
// }
public function forgetPassword()
{
    try {
        if ($this->request->getMethod() === 'GET') {
            log_message('info', 'ForgetPassword GET request - showing email form');
            return view('auth/otpEmail');   // email enter view show
        }

        if ($this->request->getMethod() === 'POST') {
            $userEmail = $this->request->getVar('email');
            log_message('info', 'ForgetPassword POST request - Email submitted: ' . $userEmail);

            if (!$userEmail) {
                log_message('warning', 'ForgetPassword: No email provided');
                return redirect()->back()->with('message','Please Provide Email');
            }

            if (!$this->validate(['email' => 'required|valid_email'])) {
                log_message('warning', 'ForgetPassword: Invalid email format: ' . $userEmail);
                return redirect()->back()->with('message','Invalid Email');
            }

            $userModel = new UserModel();
            $verifyEmail = $userModel->where('email', $userEmail)->first();
            if (!$verifyEmail) {
                log_message('error','ForgetPassword: User not found: ' . $userEmail);
                return redirect()->back()->with('message','Invalid user');
            }
            log_message('info', 'ForgetPassword: User verified in DB');

            $otpModel = new OtpModel();
            $deleted = $otpModel->where('email', $userEmail)->delete();
            log_message('info', 'ForgetPassword: Deleted existing OTP records: ' . print_r($deleted, true));

            $otp = rand(100000, 999999);
            $expiresAt = date('Y-m-d H:i:s', strtotime('+5 minutes'));
            $inserted = $otpModel->insert([
                'email' => $userEmail,
                'otp' => $otp,
                'expires_at' => $expiresAt,
            ]);
            log_message('info', 'ForgetPassword: New OTP inserted: ' . $otp . ', Insert result: ' . print_r($inserted, true));

            $email = \Config\Services::email();
            $email->setTo($userEmail);
            $email->setSubject('Your OTP for Password Reset');
            $email->setMailType('html');      
            $email->setNewline("\r\n");       
            $email->setCRLF("\r\n");          

            $message = "
                Hello, <br><br>
                Your OTP for password reset is: <b>$otp</b><br>
                It will expire in 5 minutes.<br><br>
                Thanks,<br>
                Todo App
            ";
            $email->setMessage($message);

            log_message('info', 'ForgetPassword: Sending email to ' . $userEmail);

            if ($email->send()) {
                log_message('info', 'ForgetPassword: Email sent successfully to ' . $userEmail);
                session()->set('email',$userEmail);
                return view('auth/otp',['message'=>'Otp send Successfully']);
            } else {
                $debug = $email->printDebugger(['headers','subject','body','server']);
                log_message('error', 'ForgetPassword: Email failed to send. Debug info: ' . print_r($debug, true));
                return redirect()->back()->with('message', 'Failed to send OTP. Try again.');
            }
        }

    } catch (\Throwable $th) {
        log_message('error','ForgetPassword API fail: '.$th->getMessage().' Trace: '.$th->getTraceAsString());
        return redirect()->back()->with('message','Forget password API failed');
    }
}

public function verifyOtp(){
    try {
        $userOtp=$this->request->getVar('otp');
        if(!$userOtp){
            return redirect()->back()->with('message','please provide valid otp');
        }
        $otpModel=new OtpModel();
        $savedOtp=$otpModel->where('otp',$userOtp)->first();
        if(!$savedOtp||$savedOtp['otp']!=$userOtp){
            log_message('error','otp not found in database');
             return redirect()->to('/forgetpassword');//get request so again user enter email again sedn otp  then this do again
        }
       log_message('info','opt match now redirect on new password ');
       return redirect()->to('/new-password')->with('message','enter new password');
    } catch (\Throwable $th) {
        log_message('error','opt verify api fail '.print_r($th->getMessage(),true));
         return redirect()->to('/forgetpassword');//get request so again user enter email again sedn otp  then this do again

    }
}


public function newPassword()
{
    try {
        // GET: show form
        if ($this->request->getMethod() === 'GET') {
            return view('auth/newPassword');//here retun view when a call come from verifyotp aftter success opt match
        }

        // POST: handle new password
        if ($this->request->getMethod() === 'POST') {
            $userPassword = $this->request->getVar('password');
            $email = session()->get('email');

            if (!$userPassword || !$email) {
                log_message('error','Password or email missing in newPassword API');
                return redirect()->to('/forgetpassword')->with('message', 'Please try again');
            }

            $userModel = new UserModel();
            $findUser = $userModel->where('email', $email)->first();

            if (!$findUser) {
                log_message('error','User not found in newPassword API');
                return redirect()->to('/forgetpassword')->with('message', 'User not found');
            }

            $hashedPassword = password_hash($userPassword, PASSWORD_DEFAULT);
            $userModel->update($findUser['id'], ['password' => $hashedPassword]);

            // Clear email from session after password reset
            session()->remove('email');

            return redirect()->to('/login')->with('message', 'Password changed successfully');
        }

    } catch (\Throwable $th) {
        log_message('error','newPassword API error: ' . $th->getMessage());
        return redirect()->to('/forgetpassword')->with('message', 'Something went wrong');
    }
}

//* $routes->get('dashboard/update-profile', 'Auth::updateProfile');
public function updateProfile()
{
    try {
        if ($this->request->getMethod() === 'GET') {
            return view('dashboard/updateForm');
        }

        $userId = session()->get('user_id');
        if (!$userId) {
            return redirect()->to('login');
        }

        $userData = $this->request->getVar();

        $updateData = [];

        // NAME
        if (!empty($userData['name'])) {
            $updateData['name'] = $userData['name'];
        }

        // BIO
        if (!empty($userData['bio'])) {
            $updateData['bio'] = $userData['bio'];
        }

        // -------------------------------
        // PASSWORD UPDATE LOGIC
        // -------------------------------
        $newPass     = $userData['new_password'] ?? '';
        $confirmPass = $userData['confirm_password'] ?? '';

        if (!empty($newPass) || !empty($confirmPass)) {

            // Check match
            if ($newPass !== $confirmPass) {
                return redirect()->back()->with('message', 'New password & confirm password do not match');
            }

            // Hash password
            $updateData['password'] = password_hash($newPass, PASSWORD_DEFAULT);
        }

        // If nothing to update
        if (empty($updateData)) {
            return redirect()->back()->with('message', 'No data to update');
        }

        // Update database
        $userModel = new UserModel();
        $userModel->update($userId, $updateData);

        // Update session name if changed
        if (isset($updateData['name'])) {
            session()->set('name', $updateData['name']);
        }

        return redirect()->to('dashboard')->with('message', 'Profile updated successfully');

    } catch (\Throwable $th) {
        log_message('error', 'updateProfile error: ' . $th->getMessage());
        return redirect()->back()->with('message', 'Something went wrong');
    }
}

public function logout(){
    $session=\Config\Services::session();
    $session->destroy();
    return redirect()->to('login')->with('message','logout success');
}
      
}