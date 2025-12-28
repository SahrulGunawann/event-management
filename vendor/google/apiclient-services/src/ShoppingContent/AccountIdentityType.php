<?php


namespace Google\Service\ShoppingContent;

class AccountIdentityType extends \Google\Model
{
  
  public $selfIdentified;

  
  public function setSelfIdentified($selfIdentified)
  {
    $this->selfIdentified = $selfIdentified;
  }
  
  public function getSelfIdentified()
  {
    return $this->selfIdentified;
  }
}


class_alias(AccountIdentityType::class, 'Google_Service_ShoppingContent_AccountIdentityType');
