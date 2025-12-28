<?php


namespace Google\Service\VMwareEngine;

class Node extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_UPGRADING = 'UPGRADING';
  
  public $customCoreCount;
  
  public $fqdn;
  
  public $internalIp;
  
  public $name;
  
  public $nodeTypeId;
  
  public $state;
  
  public $version;

  
  public function setCustomCoreCount($customCoreCount)
  {
    $this->customCoreCount = $customCoreCount;
  }
  
  public function getCustomCoreCount()
  {
    return $this->customCoreCount;
  }
  
  public function setFqdn($fqdn)
  {
    $this->fqdn = $fqdn;
  }
  
  public function getFqdn()
  {
    return $this->fqdn;
  }
  
  public function setInternalIp($internalIp)
  {
    $this->internalIp = $internalIp;
  }
  
  public function getInternalIp()
  {
    return $this->internalIp;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeTypeId($nodeTypeId)
  {
    $this->nodeTypeId = $nodeTypeId;
  }
  
  public function getNodeTypeId()
  {
    return $this->nodeTypeId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Node::class, 'Google_Service_VMwareEngine_Node');
