<?php


namespace Google\Service\CCAIPlatform;

class InstanceConfig extends \Google\Model
{
  
  public const INSTANCE_SIZE_INSTANCE_SIZE_UNSPECIFIED = 'INSTANCE_SIZE_UNSPECIFIED';
  
  public const INSTANCE_SIZE_STANDARD_SMALL = 'STANDARD_SMALL';
  
  public const INSTANCE_SIZE_STANDARD_MEDIUM = 'STANDARD_MEDIUM';
  
  public const INSTANCE_SIZE_STANDARD_LARGE = 'STANDARD_LARGE';
  
  public const INSTANCE_SIZE_STANDARD_XLARGE = 'STANDARD_XLARGE';
  
  public const INSTANCE_SIZE_STANDARD_2XLARGE = 'STANDARD_2XLARGE';
  
  public const INSTANCE_SIZE_STANDARD_3XLARGE = 'STANDARD_3XLARGE';
  
  public const INSTANCE_SIZE_MULTIREGION_SMALL = 'MULTIREGION_SMALL';
  
  public const INSTANCE_SIZE_MULTIREGION_MEDIUM = 'MULTIREGION_MEDIUM';
  
  public const INSTANCE_SIZE_MULTIREGION_LARGE = 'MULTIREGION_LARGE';
  
  public const INSTANCE_SIZE_MULTIREGION_XLARGE = 'MULTIREGION_XLARGE';
  
  public const INSTANCE_SIZE_MULTIREGION_2XLARGE = 'MULTIREGION_2XLARGE';
  
  public const INSTANCE_SIZE_MULTIREGION_3XLARGE = 'MULTIREGION_3XLARGE';
  
  public const INSTANCE_SIZE_DEV_SMALL = 'DEV_SMALL';
  
  public const INSTANCE_SIZE_SANDBOX_SMALL = 'SANDBOX_SMALL';
  
  public const INSTANCE_SIZE_TRIAL_SMALL = 'TRIAL_SMALL';
  
  public const INSTANCE_SIZE_TIME_LIMITED_TRIAL_SMALL = 'TIME_LIMITED_TRIAL_SMALL';
  
  public $instanceSize;

  
  public function setInstanceSize($instanceSize)
  {
    $this->instanceSize = $instanceSize;
  }
  
  public function getInstanceSize()
  {
    return $this->instanceSize;
  }
}


class_alias(InstanceConfig::class, 'Google_Service_CCAIPlatform_InstanceConfig');
