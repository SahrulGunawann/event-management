<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2CloudControl extends \Google\Model
{
  
  public const TYPE_CLOUD_CONTROL_TYPE_UNSPECIFIED = 'CLOUD_CONTROL_TYPE_UNSPECIFIED';
  
  public const TYPE_BUILT_IN = 'BUILT_IN';
  
  public const TYPE_CUSTOM = 'CUSTOM';
  
  public $cloudControlName;
  
  public $policyType;
  
  public $type;
  
  public $version;

  
  public function setCloudControlName($cloudControlName)
  {
    $this->cloudControlName = $cloudControlName;
  }
  
  public function getCloudControlName()
  {
    return $this->cloudControlName;
  }
  
  public function setPolicyType($policyType)
  {
    $this->policyType = $policyType;
  }
  
  public function getPolicyType()
  {
    return $this->policyType;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudSecuritycenterV2CloudControl::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2CloudControl');
