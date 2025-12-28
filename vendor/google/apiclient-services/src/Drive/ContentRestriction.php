<?php


namespace Google\Service\Drive;

class ContentRestriction extends \Google\Model
{
  
  public $ownerRestricted;
  
  public $readOnly;
  
  public $reason;
  protected $restrictingUserType = User::class;
  protected $restrictingUserDataType = '';
  
  public $restrictionTime;
  
  public $systemRestricted;
  
  public $type;

  
  public function setOwnerRestricted($ownerRestricted)
  {
    $this->ownerRestricted = $ownerRestricted;
  }
  
  public function getOwnerRestricted()
  {
    return $this->ownerRestricted;
  }
  
  public function setReadOnly($readOnly)
  {
    $this->readOnly = $readOnly;
  }
  
  public function getReadOnly()
  {
    return $this->readOnly;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setRestrictingUser(User $restrictingUser)
  {
    $this->restrictingUser = $restrictingUser;
  }
  
  public function getRestrictingUser()
  {
    return $this->restrictingUser;
  }
  
  public function setRestrictionTime($restrictionTime)
  {
    $this->restrictionTime = $restrictionTime;
  }
  
  public function getRestrictionTime()
  {
    return $this->restrictionTime;
  }
  
  public function setSystemRestricted($systemRestricted)
  {
    $this->systemRestricted = $systemRestricted;
  }
  
  public function getSystemRestricted()
  {
    return $this->systemRestricted;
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


class_alias(ContentRestriction::class, 'Google_Service_Drive_ContentRestriction');
