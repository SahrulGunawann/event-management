<?php


namespace Google\Service\ShoppingContent;

class AccountGoogleMyBusinessLink extends \Google\Model
{
  
  public $gmbAccountId;
  
  public $gmbEmail;
  
  public $status;

  
  public function setGmbAccountId($gmbAccountId)
  {
    $this->gmbAccountId = $gmbAccountId;
  }
  
  public function getGmbAccountId()
  {
    return $this->gmbAccountId;
  }
  
  public function setGmbEmail($gmbEmail)
  {
    $this->gmbEmail = $gmbEmail;
  }
  
  public function getGmbEmail()
  {
    return $this->gmbEmail;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(AccountGoogleMyBusinessLink::class, 'Google_Service_ShoppingContent_AccountGoogleMyBusinessLink');
