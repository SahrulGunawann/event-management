<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class ClientUser extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_INVITED = 'INVITED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public $email;
  
  public $name;
  
  public $state;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ClientUser::class, 'Google_Service_AuthorizedBuyersMarketplace_ClientUser');
