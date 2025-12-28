<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminProxyConfig extends \Google\Collection
{
  protected $collection_key = 'noProxy';
  
  public $noProxy;
  
  public $uri;

  
  public function setNoProxy($noProxy)
  {
    $this->noProxy = $noProxy;
  }
  
  public function getNoProxy()
  {
    return $this->noProxy;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(BareMetalAdminProxyConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminProxyConfig');
