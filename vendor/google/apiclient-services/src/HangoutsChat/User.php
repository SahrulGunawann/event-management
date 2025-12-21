<?php


namespace Google\Service\HangoutsChat;

class User extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_HUMAN = 'HUMAN';
  
  public const TYPE_BOT = 'BOT';
  
  public $displayName;
  
  public $domainId;
  
  public $isAnonymous;
  
  public $name;
  
  public $type;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDomainId($domainId)
  {
    $this->domainId = $domainId;
  }
  
  public function getDomainId()
  {
    return $this->domainId;
  }
  
  public function setIsAnonymous($isAnonymous)
  {
    $this->isAnonymous = $isAnonymous;
  }
  
  public function getIsAnonymous()
  {
    return $this->isAnonymous;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(User::class, 'Google_Service_HangoutsChat_User');
