<?php


namespace Google\Service\AIPlatformNotebooks;

class ConfidentialInstanceConfig extends \Google\Model
{
  
  public const CONFIDENTIAL_INSTANCE_TYPE_CONFIDENTIAL_INSTANCE_TYPE_UNSPECIFIED = 'CONFIDENTIAL_INSTANCE_TYPE_UNSPECIFIED';
  
  public const CONFIDENTIAL_INSTANCE_TYPE_SEV = 'SEV';
  
  public $confidentialInstanceType;

  
  public function setConfidentialInstanceType($confidentialInstanceType)
  {
    $this->confidentialInstanceType = $confidentialInstanceType;
  }
  
  public function getConfidentialInstanceType()
  {
    return $this->confidentialInstanceType;
  }
}


class_alias(ConfidentialInstanceConfig::class, 'Google_Service_AIPlatformNotebooks_ConfidentialInstanceConfig');
