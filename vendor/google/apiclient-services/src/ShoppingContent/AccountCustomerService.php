<?php


namespace Google\Service\ShoppingContent;

class AccountCustomerService extends \Google\Model
{
  
  public $email;
  
  public $phoneNumber;
  
  public $url;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(AccountCustomerService::class, 'Google_Service_ShoppingContent_AccountCustomerService');
