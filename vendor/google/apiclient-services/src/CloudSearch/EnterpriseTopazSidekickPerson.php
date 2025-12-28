<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickPerson extends \Google\Model
{
  public const AFFINITY_LEVEL_UNKNOWN = 'UNKNOWN';
  public const AFFINITY_LEVEL_LOW = 'LOW';
  public const AFFINITY_LEVEL_MEDIUM = 'MEDIUM';
  public const AFFINITY_LEVEL_HIGH = 'HIGH';
  
  public const ATTENDING_STATUS_AWAITING = 'AWAITING';
  
  public const ATTENDING_STATUS_YES = 'YES';
  
  public const ATTENDING_STATUS_NO = 'NO';
  
  public const ATTENDING_STATUS_MAYBE = 'MAYBE';
  
  public $affinityLevel;
  
  public $attendingStatus;
  
  public $email;
  
  public $gaiaId;
  
  public $isGroup;
  
  public $name;
  
  public $obfuscatedGaiaId;
  
  public $photoUrl;

  
  public function setAffinityLevel($affinityLevel)
  {
    $this->affinityLevel = $affinityLevel;
  }
  
  public function getAffinityLevel()
  {
    return $this->affinityLevel;
  }
  
  public function setAttendingStatus($attendingStatus)
  {
    $this->attendingStatus = $attendingStatus;
  }
  
  public function getAttendingStatus()
  {
    return $this->attendingStatus;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setGaiaId($gaiaId)
  {
    $this->gaiaId = $gaiaId;
  }
  
  public function getGaiaId()
  {
    return $this->gaiaId;
  }
  
  public function setIsGroup($isGroup)
  {
    $this->isGroup = $isGroup;
  }
  
  public function getIsGroup()
  {
    return $this->isGroup;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObfuscatedGaiaId($obfuscatedGaiaId)
  {
    $this->obfuscatedGaiaId = $obfuscatedGaiaId;
  }
  
  public function getObfuscatedGaiaId()
  {
    return $this->obfuscatedGaiaId;
  }
  
  public function setPhotoUrl($photoUrl)
  {
    $this->photoUrl = $photoUrl;
  }
  
  public function getPhotoUrl()
  {
    return $this->photoUrl;
  }
}


class_alias(EnterpriseTopazSidekickPerson::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickPerson');
