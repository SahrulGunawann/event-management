<?php


namespace Google\Service\VMwareEngine;

class PrivateConnection extends \Google\Model
{
  
  public const PEERING_STATE_PEERING_STATE_UNSPECIFIED = 'PEERING_STATE_UNSPECIFIED';
  
  public const PEERING_STATE_PEERING_ACTIVE = 'PEERING_ACTIVE';
  
  public const PEERING_STATE_PEERING_INACTIVE = 'PEERING_INACTIVE';
  
  public const ROUTING_MODE_ROUTING_MODE_UNSPECIFIED = 'ROUTING_MODE_UNSPECIFIED';
  
  public const ROUTING_MODE_GLOBAL = 'GLOBAL';
  
  public const ROUTING_MODE_REGIONAL = 'REGIONAL';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UNPROVISIONED = 'UNPROVISIONED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_PRIVATE_SERVICE_ACCESS = 'PRIVATE_SERVICE_ACCESS';
  
  public const TYPE_NETAPP_CLOUD_VOLUMES = 'NETAPP_CLOUD_VOLUMES';
  
  public const TYPE_DELL_POWERSCALE = 'DELL_POWERSCALE';
  
  public const TYPE_THIRD_PARTY_SERVICE = 'THIRD_PARTY_SERVICE';
  
  public $createTime;
  
  public $description;
  
  public $name;
  
  public $peeringId;
  
  public $peeringState;
  
  public $routingMode;
  
  public $serviceNetwork;
  
  public $state;
  
  public $type;
  
  public $uid;
  
  public $updateTime;
  
  public $vmwareEngineNetwork;
  
  public $vmwareEngineNetworkCanonical;

  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPeeringId($peeringId)
  {
    $this->peeringId = $peeringId;
  }
  
  public function getPeeringId()
  {
    return $this->peeringId;
  }
  
  public function setPeeringState($peeringState)
  {
    $this->peeringState = $peeringState;
  }
  
  public function getPeeringState()
  {
    return $this->peeringState;
  }
  
  public function setRoutingMode($routingMode)
  {
    $this->routingMode = $routingMode;
  }
  
  public function getRoutingMode()
  {
    return $this->routingMode;
  }
  
  public function setServiceNetwork($serviceNetwork)
  {
    $this->serviceNetwork = $serviceNetwork;
  }
  
  public function getServiceNetwork()
  {
    return $this->serviceNetwork;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVmwareEngineNetwork($vmwareEngineNetwork)
  {
    $this->vmwareEngineNetwork = $vmwareEngineNetwork;
  }
  
  public function getVmwareEngineNetwork()
  {
    return $this->vmwareEngineNetwork;
  }
  
  public function setVmwareEngineNetworkCanonical($vmwareEngineNetworkCanonical)
  {
    $this->vmwareEngineNetworkCanonical = $vmwareEngineNetworkCanonical;
  }
  
  public function getVmwareEngineNetworkCanonical()
  {
    return $this->vmwareEngineNetworkCanonical;
  }
}


class_alias(PrivateConnection::class, 'Google_Service_VMwareEngine_PrivateConnection');
