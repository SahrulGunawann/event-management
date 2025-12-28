<?php


namespace Google\Service\VMMigrationService;

class AppliedLicense extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_NONE = 'NONE';
  
  public const TYPE_PAYG = 'PAYG';
  
  public const TYPE_BYOL = 'BYOL';
  
  public $osLicense;
  
  public $type;

  
  public function setOsLicense($osLicense)
  {
    $this->osLicense = $osLicense;
  }
  
  public function getOsLicense()
  {
    return $this->osLicense;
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


class_alias(AppliedLicense::class, 'Google_Service_VMMigrationService_AppliedLicense');
