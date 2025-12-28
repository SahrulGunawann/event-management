<?php


namespace Google\Service\Baremetalsolution;

class UserAccount extends \Google\Model
{
  
  public $encryptedPassword;
  
  public $kmsKeyVersion;

  
  public function setEncryptedPassword($encryptedPassword)
  {
    $this->encryptedPassword = $encryptedPassword;
  }
  
  public function getEncryptedPassword()
  {
    return $this->encryptedPassword;
  }
  
  public function setKmsKeyVersion($kmsKeyVersion)
  {
    $this->kmsKeyVersion = $kmsKeyVersion;
  }
  
  public function getKmsKeyVersion()
  {
    return $this->kmsKeyVersion;
  }
}


class_alias(UserAccount::class, 'Google_Service_Baremetalsolution_UserAccount');
