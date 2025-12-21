<?php


namespace Google\Service\AIPlatformNotebooks;

class RuntimeAccessConfig extends \Google\Model
{
  
  public $accessType;
  
  public $proxyUri;
  
  public $runtimeOwner;

  
  public function setAccessType($accessType)
  {
    $this->accessType = $accessType;
  }
  
  public function getAccessType()
  {
    return $this->accessType;
  }
  
  public function setProxyUri($proxyUri)
  {
    $this->proxyUri = $proxyUri;
  }
  
  public function getProxyUri()
  {
    return $this->proxyUri;
  }
  
  public function setRuntimeOwner($runtimeOwner)
  {
    $this->runtimeOwner = $runtimeOwner;
  }
  
  public function getRuntimeOwner()
  {
    return $this->runtimeOwner;
  }
}


class_alias(RuntimeAccessConfig::class, 'Google_Service_AIPlatformNotebooks_RuntimeAccessConfig');
