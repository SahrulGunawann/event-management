<?php


namespace Google\Service\AndroidPublisher;

class User extends \Google\Collection
{
  
  public const ACCESS_STATE_ACCESS_STATE_UNSPECIFIED = 'ACCESS_STATE_UNSPECIFIED';
  
  public const ACCESS_STATE_INVITED = 'INVITED';
  
  public const ACCESS_STATE_INVITATION_EXPIRED = 'INVITATION_EXPIRED';
  
  public const ACCESS_STATE_ACCESS_GRANTED = 'ACCESS_GRANTED';
  
  public const ACCESS_STATE_ACCESS_EXPIRED = 'ACCESS_EXPIRED';
  protected $collection_key = 'grants';
  
  public $accessState;
  
  public $developerAccountPermissions;
  
  public $email;
  
  public $expirationTime;
  protected $grantsType = Grant::class;
  protected $grantsDataType = 'array';
  
  public $name;
  
  public $partial;

  
  public function setAccessState($accessState)
  {
    $this->accessState = $accessState;
  }
  
  public function getAccessState()
  {
    return $this->accessState;
  }
  
  public function setDeveloperAccountPermissions($developerAccountPermissions)
  {
    $this->developerAccountPermissions = $developerAccountPermissions;
  }
  
  public function getDeveloperAccountPermissions()
  {
    return $this->developerAccountPermissions;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setExpirationTime($expirationTime)
  {
    $this->expirationTime = $expirationTime;
  }
  
  public function getExpirationTime()
  {
    return $this->expirationTime;
  }
  
  public function setGrants($grants)
  {
    $this->grants = $grants;
  }
  
  public function getGrants()
  {
    return $this->grants;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPartial($partial)
  {
    $this->partial = $partial;
  }
  
  public function getPartial()
  {
    return $this->partial;
  }
}


class_alias(User::class, 'Google_Service_AndroidPublisher_User');
