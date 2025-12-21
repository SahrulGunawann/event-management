<?php


namespace Google\Service\CloudOSLogin;

class ImportSshPublicKeyResponse extends \Google\Model
{
  
  public $details;
  protected $loginProfileType = LoginProfile::class;
  protected $loginProfileDataType = '';

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setLoginProfile(LoginProfile $loginProfile)
  {
    $this->loginProfile = $loginProfile;
  }
  
  public function getLoginProfile()
  {
    return $this->loginProfile;
  }
}


class_alias(ImportSshPublicKeyResponse::class, 'Google_Service_CloudOSLogin_ImportSshPublicKeyResponse');
