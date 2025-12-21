<?php


namespace Google\Service\AccessApproval;

class AccessApprovalServiceAccount extends \Google\Model
{
  
  public $accountEmail;
  
  public $name;

  
  public function setAccountEmail($accountEmail)
  {
    $this->accountEmail = $accountEmail;
  }
  
  public function getAccountEmail()
  {
    return $this->accountEmail;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(AccessApprovalServiceAccount::class, 'Google_Service_AccessApproval_AccessApprovalServiceAccount');
