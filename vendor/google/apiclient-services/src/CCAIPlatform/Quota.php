<?php


namespace Google\Service\CCAIPlatform;

class Quota extends \Google\Model
{
  
  public const CONTACT_CENTER_INSTANCE_SIZE_INSTANCE_SIZE_UNSPECIFIED = 'INSTANCE_SIZE_UNSPECIFIED';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_STANDARD_SMALL = 'STANDARD_SMALL';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_STANDARD_MEDIUM = 'STANDARD_MEDIUM';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_STANDARD_LARGE = 'STANDARD_LARGE';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_STANDARD_XLARGE = 'STANDARD_XLARGE';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_STANDARD_2XLARGE = 'STANDARD_2XLARGE';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_STANDARD_3XLARGE = 'STANDARD_3XLARGE';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_MULTIREGION_SMALL = 'MULTIREGION_SMALL';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_MULTIREGION_MEDIUM = 'MULTIREGION_MEDIUM';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_MULTIREGION_LARGE = 'MULTIREGION_LARGE';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_MULTIREGION_XLARGE = 'MULTIREGION_XLARGE';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_MULTIREGION_2XLARGE = 'MULTIREGION_2XLARGE';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_MULTIREGION_3XLARGE = 'MULTIREGION_3XLARGE';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_DEV_SMALL = 'DEV_SMALL';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_SANDBOX_SMALL = 'SANDBOX_SMALL';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_TRIAL_SMALL = 'TRIAL_SMALL';
  
  public const CONTACT_CENTER_INSTANCE_SIZE_TIME_LIMITED_TRIAL_SMALL = 'TIME_LIMITED_TRIAL_SMALL';
  
  public $contactCenterCountLimit;
  
  public $contactCenterCountSum;
  
  public $contactCenterInstanceSize;

  
  public function setContactCenterCountLimit($contactCenterCountLimit)
  {
    $this->contactCenterCountLimit = $contactCenterCountLimit;
  }
  
  public function getContactCenterCountLimit()
  {
    return $this->contactCenterCountLimit;
  }
  
  public function setContactCenterCountSum($contactCenterCountSum)
  {
    $this->contactCenterCountSum = $contactCenterCountSum;
  }
  
  public function getContactCenterCountSum()
  {
    return $this->contactCenterCountSum;
  }
  
  public function setContactCenterInstanceSize($contactCenterInstanceSize)
  {
    $this->contactCenterInstanceSize = $contactCenterInstanceSize;
  }
  
  public function getContactCenterInstanceSize()
  {
    return $this->contactCenterInstanceSize;
  }
}


class_alias(Quota::class, 'Google_Service_CCAIPlatform_Quota');
