<?php


namespace Google\Service\Vault;

class UserInfo extends \Google\Model
{
  
  public $displayName;
  
  public $email;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
}


class_alias(UserInfo::class, 'Google_Service_Vault_UserInfo');
