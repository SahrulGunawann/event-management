<?php


namespace Google\Service\AlertCenter;

class User extends \Google\Model
{
  
  public $displayName;
  
  public $emailAddress;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
}


class_alias(User::class, 'Google_Service_AlertCenter_User');
