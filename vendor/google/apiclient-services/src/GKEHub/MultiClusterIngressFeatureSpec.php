<?php


namespace Google\Service\GKEHub;

class MultiClusterIngressFeatureSpec extends \Google\Model
{
  
  public $configMembership;

  
  public function setConfigMembership($configMembership)
  {
    $this->configMembership = $configMembership;
  }
  
  public function getConfigMembership()
  {
    return $this->configMembership;
  }
}


class_alias(MultiClusterIngressFeatureSpec::class, 'Google_Service_GKEHub_MultiClusterIngressFeatureSpec');
