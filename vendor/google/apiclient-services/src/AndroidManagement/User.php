<?php


namespace Google\Service\AndroidManagement;

class User extends \Google\Model
{
  
  public $accountIdentifier;

  
  public function setAccountIdentifier($accountIdentifier)
  {
    $this->accountIdentifier = $accountIdentifier;
  }
  
  public function getAccountIdentifier()
  {
    return $this->accountIdentifier;
  }
}


class_alias(User::class, 'Google_Service_AndroidManagement_User');
