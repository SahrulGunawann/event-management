<?php


namespace Google\Service\AlertCenter;

class AccountWarning extends \Google\Model
{
  
  public $email;
  protected $loginDetailsType = LoginDetails::class;
  protected $loginDetailsDataType = '';

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setLoginDetails(LoginDetails $loginDetails)
  {
    $this->loginDetails = $loginDetails;
  }
  
  public function getLoginDetails()
  {
    return $this->loginDetails;
  }
}


class_alias(AccountWarning::class, 'Google_Service_AlertCenter_AccountWarning');
