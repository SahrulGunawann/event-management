<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class Contact extends \Google\Model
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


class_alias(Contact::class, 'Google_Service_AuthorizedBuyersMarketplace_Contact');
