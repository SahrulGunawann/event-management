<?php


namespace Google\Service\Compute;

class TargetTcpProxy extends \Google\Model
{
  public const PROXY_HEADER_NONE = 'NONE';
  public const PROXY_HEADER_PROXY_V1 = 'PROXY_V1';
  
  public $creationTimestamp;
  
  public $description;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $proxyBind;
  
  public $proxyHeader;
  
  public $region;
  
  public $selfLink;
  
  public $service;

  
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
  
  public function setProxyHeader($proxyHeader)
  {
    $this->proxyHeader = $proxyHeader;
  }
  
  public function getProxyHeader()
  {
    return $this->proxyHeader;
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
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(TargetTcpProxy::class, 'Google_Service_Compute_TargetTcpProxy');
