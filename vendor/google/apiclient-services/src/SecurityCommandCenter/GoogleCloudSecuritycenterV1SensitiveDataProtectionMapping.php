<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1SensitiveDataProtectionMapping extends \Google\Model
{
  
  public const HIGH_SENSITIVITY_MAPPING_RESOURCE_VALUE_UNSPECIFIED = 'RESOURCE_VALUE_UNSPECIFIED';
  
  public const HIGH_SENSITIVITY_MAPPING_HIGH = 'HIGH';
  
  public const HIGH_SENSITIVITY_MAPPING_MEDIUM = 'MEDIUM';
  
  public const HIGH_SENSITIVITY_MAPPING_LOW = 'LOW';
  
  public const HIGH_SENSITIVITY_MAPPING_NONE = 'NONE';
  
  public const MEDIUM_SENSITIVITY_MAPPING_RESOURCE_VALUE_UNSPECIFIED = 'RESOURCE_VALUE_UNSPECIFIED';
  
  public const MEDIUM_SENSITIVITY_MAPPING_HIGH = 'HIGH';
  
  public const MEDIUM_SENSITIVITY_MAPPING_MEDIUM = 'MEDIUM';
  
  public const MEDIUM_SENSITIVITY_MAPPING_LOW = 'LOW';
  
  public const MEDIUM_SENSITIVITY_MAPPING_NONE = 'NONE';
  
  public $highSensitivityMapping;
  
  public $mediumSensitivityMapping;

  
  public function setHighSensitivityMapping($highSensitivityMapping)
  {
    $this->highSensitivityMapping = $highSensitivityMapping;
  }
  
  public function getHighSensitivityMapping()
  {
    return $this->highSensitivityMapping;
  }
  
  public function setMediumSensitivityMapping($mediumSensitivityMapping)
  {
    $this->mediumSensitivityMapping = $mediumSensitivityMapping;
  }
  
  public function getMediumSensitivityMapping()
  {
    return $this->mediumSensitivityMapping;
  }
}


class_alias(GoogleCloudSecuritycenterV1SensitiveDataProtectionMapping::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1SensitiveDataProtectionMapping');
