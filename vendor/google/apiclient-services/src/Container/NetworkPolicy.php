<?php


namespace Google\Service\Container;

class NetworkPolicy extends \Google\Model
{
  
  public const PROVIDER_PROVIDER_UNSPECIFIED = 'PROVIDER_UNSPECIFIED';
  
  public const PROVIDER_CALICO = 'CALICO';
  
  public $enabled;
  
  public $provider;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
}


class_alias(NetworkPolicy::class, 'Google_Service_Container_NetworkPolicy');
