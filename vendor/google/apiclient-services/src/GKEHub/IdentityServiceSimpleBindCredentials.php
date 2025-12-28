<?php


namespace Google\Service\GKEHub;

class IdentityServiceSimpleBindCredentials extends \Google\Model
{
  
  public $dn;
  
  public $encryptedPassword;
  
  public $password;

  
  public function setDn($dn)
  {
    $this->dn = $dn;
  }
  
  public function getDn()
  {
    return $this->dn;
  }
  
  public function setEncryptedPassword($encryptedPassword)
  {
    $this->encryptedPassword = $encryptedPassword;
  }
  
  public function getEncryptedPassword()
  {
    return $this->encryptedPassword;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
}


class_alias(IdentityServiceSimpleBindCredentials::class, 'Google_Service_GKEHub_IdentityServiceSimpleBindCredentials');
