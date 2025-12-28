<?php


namespace Google\Service\Compute;

class TargetHttpProxy extends \Google\Model
{
  
  public $creationTimestamp;
  
  public $description;
  
  public $fingerprint;
  
  public $httpKeepAliveTimeoutSec;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $proxyBind;
  
  public $region;
  
  public $selfLink;
  
  public $urlMap;

  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setHttpKeepAliveTimeoutSec($httpKeepAliveTimeoutSec)
  {
    $this->httpKeepAliveTimeoutSec = $httpKeepAliveTimeoutSec;
  }
  
  public function getHttpKeepAliveTimeoutSec()
  {
    return $this->httpKeepAliveTimeoutSec;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProxyBind($proxyBind)
  {
    $this->proxyBind = $proxyBind;
  }
  
  public function getProxyBind()
  {
    return $this->proxyBind;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setUrlMap($urlMap)
  {
    $this->urlMap = $urlMap;
  }
  
  public function getUrlMap()
  {
    return $this->urlMap;
  }
}


class_alias(TargetHttpProxy::class, 'Google_Service_Compute_TargetHttpProxy');
