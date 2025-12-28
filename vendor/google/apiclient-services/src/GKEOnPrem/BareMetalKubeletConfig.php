<?php


namespace Google\Service\GKEOnPrem;

class BareMetalKubeletConfig extends \Google\Model
{
  
  public $registryBurst;
  
  public $registryPullQps;
  
  public $serializeImagePullsDisabled;

  
  public function setRegistryBurst($registryBurst)
  {
    $this->registryBurst = $registryBurst;
  }
  
  public function getRegistryBurst()
  {
    return $this->registryBurst;
  }
  
  public function setRegistryPullQps($registryPullQps)
  {
    $this->registryPullQps = $registryPullQps;
  }
  
  public function getRegistryPullQps()
  {
    return $this->registryPullQps;
  }
  
  public function setSerializeImagePullsDisabled($serializeImagePullsDisabled)
  {
    $this->serializeImagePullsDisabled = $serializeImagePullsDisabled;
  }
  
  public function getSerializeImagePullsDisabled()
  {
    return $this->serializeImagePullsDisabled;
  }
}


class_alias(BareMetalKubeletConfig::class, 'Google_Service_GKEOnPrem_BareMetalKubeletConfig');
