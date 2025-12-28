<?php


namespace Google\Service\NetworkServices;

class Mesh extends \Google\Model
{
  
  public const ENVOY_HEADERS_ENVOY_HEADERS_UNSPECIFIED = 'ENVOY_HEADERS_UNSPECIFIED';
  
  public const ENVOY_HEADERS_NONE = 'NONE';
  
  public const ENVOY_HEADERS_DEBUG_HEADERS = 'DEBUG_HEADERS';
  
  public $createTime;
  
  public $description;
  
  public $envoyHeaders;
  
  public $interceptionPort;
  
  public $labels;
  
  public $name;
  
  public $selfLink;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnvoyHeaders($envoyHeaders)
  {
    $this->envoyHeaders = $envoyHeaders;
  }
  
  public function getEnvoyHeaders()
  {
    return $this->envoyHeaders;
  }
  
  public function setInterceptionPort($interceptionPort)
  {
    $this->interceptionPort = $interceptionPort;
  }
  
  public function getInterceptionPort()
  {
    return $this->interceptionPort;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Mesh::class, 'Google_Service_NetworkServices_Mesh');
