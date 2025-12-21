<?php


namespace Google\Service\Compute;

class ConfidentialInstanceConfig extends \Google\Model
{
  
  public const CONFIDENTIAL_INSTANCE_TYPE_CONFIDENTIAL_INSTANCE_TYPE_UNSPECIFIED = 'CONFIDENTIAL_INSTANCE_TYPE_UNSPECIFIED';
  
  public const CONFIDENTIAL_INSTANCE_TYPE_SEV = 'SEV';
  
  public const CONFIDENTIAL_INSTANCE_TYPE_SEV_SNP = 'SEV_SNP';
  
  public const CONFIDENTIAL_INSTANCE_TYPE_TDX = 'TDX';
  
  public $confidentialInstanceType;
  
  public $enableConfidentialCompute;

  
  public function setConfidentialInstanceType($confidentialInstanceType)
  {
    $this->confidentialInstanceType = $confidentialInstanceType;
  }
  
  public function getConfidentialInstanceType()
  {
    return $this->confidentialInstanceType;
  }
  
  public function setEnableConfidentialCompute($enableConfidentialCompute)
  {
    $this->enableConfidentialCompute = $enableConfidentialCompute;
  }
  
  public function getEnableConfidentialCompute()
  {
    return $this->enableConfidentialCompute;
  }
}


class_alias(ConfidentialInstanceConfig::class, 'Google_Service_Compute_ConfidentialInstanceConfig');
