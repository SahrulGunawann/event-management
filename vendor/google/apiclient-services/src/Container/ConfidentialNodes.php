<?php


namespace Google\Service\Container;

class ConfidentialNodes extends \Google\Model
{
  
  public const CONFIDENTIAL_INSTANCE_TYPE_CONFIDENTIAL_INSTANCE_TYPE_UNSPECIFIED = 'CONFIDENTIAL_INSTANCE_TYPE_UNSPECIFIED';
  
  public const CONFIDENTIAL_INSTANCE_TYPE_SEV = 'SEV';
  
  public const CONFIDENTIAL_INSTANCE_TYPE_SEV_SNP = 'SEV_SNP';
  
  public const CONFIDENTIAL_INSTANCE_TYPE_TDX = 'TDX';
  
  public $confidentialInstanceType;
  
  public $enabled;

  
  public function setConfidentialInstanceType($confidentialInstanceType)
  {
    $this->confidentialInstanceType = $confidentialInstanceType;
  }
  
  public function getConfidentialInstanceType()
  {
    return $this->confidentialInstanceType;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(ConfidentialNodes::class, 'Google_Service_Container_ConfidentialNodes');
