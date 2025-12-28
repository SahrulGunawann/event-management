<?php


namespace Google\Service\ArtifactRegistry;

class VPCSCConfig extends \Google\Model
{
  
  public const VPCSC_POLICY_VPCSC_POLICY_UNSPECIFIED = 'VPCSC_POLICY_UNSPECIFIED';
  
  public const VPCSC_POLICY_DENY = 'DENY';
  
  public const VPCSC_POLICY_ALLOW = 'ALLOW';
  
  public $name;
  
  public $vpcscPolicy;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setVpcscPolicy($vpcscPolicy)
  {
    $this->vpcscPolicy = $vpcscPolicy;
  }
  
  public function getVpcscPolicy()
  {
    return $this->vpcscPolicy;
  }
}


class_alias(VPCSCConfig::class, 'Google_Service_ArtifactRegistry_VPCSCConfig');
