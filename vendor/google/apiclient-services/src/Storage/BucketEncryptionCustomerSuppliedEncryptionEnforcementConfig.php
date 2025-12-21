<?php


namespace Google\Service\Storage;

class BucketEncryptionCustomerSuppliedEncryptionEnforcementConfig extends \Google\Model
{
  
  public const RESTRICTION_MODE_NotRestricted = 'NotRestricted';
  
  public const RESTRICTION_MODE_FullyRestricted = 'FullyRestricted';
  
  public $effectiveTime;
  
  public $restrictionMode;

  
  public function setEffectiveTime($effectiveTime)
  {
    $this->effectiveTime = $effectiveTime;
  }
  
  public function getEffectiveTime()
  {
    return $this->effectiveTime;
  }
  
  public function setRestrictionMode($restrictionMode)
  {
    $this->restrictionMode = $restrictionMode;
  }
  
  public function getRestrictionMode()
  {
    return $this->restrictionMode;
  }
}


class_alias(BucketEncryptionCustomerSuppliedEncryptionEnforcementConfig::class, 'Google_Service_Storage_BucketEncryptionCustomerSuppliedEncryptionEnforcementConfig');
