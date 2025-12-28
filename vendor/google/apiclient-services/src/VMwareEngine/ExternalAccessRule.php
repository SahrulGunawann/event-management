<?php


namespace Google\Service\VMwareEngine;

class ExternalAccessRule extends \Google\Collection
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_ALLOW = 'ALLOW';
  
  public const ACTION_DENY = 'DENY';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  protected $collection_key = 'sourcePorts';
  
  public $action;
  
  public $createTime;
  
  public $description;
  protected $destinationIpRangesType = IpRange::class;
  protected $destinationIpRangesDataType = 'array';
  
  public $destinationPorts;
  
  public $ipProtocol;
  
  public $name;
  
  public $priority;
  protected $sourceIpRangesType = IpRange::class;
  protected $sourceIpRangesDataType = 'array';
  
  public $sourcePorts;
  
  public $state;
  
  public $uid;
  
  public $updateTime;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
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
  
  public function setDestinationIpRanges($destinationIpRanges)
  {
    $this->destinationIpRanges = $destinationIpRanges;
  }
  
  public function getDestinationIpRanges()
  {
    return $this->destinationIpRanges;
  }
  
  public function setDestinationPorts($destinationPorts)
  {
    $this->destinationPorts = $destinationPorts;
  }
  
  public function getDestinationPorts()
  {
    return $this->destinationPorts;
  }
  
  public function setIpProtocol($ipProtocol)
  {
    $this->ipProtocol = $ipProtocol;
  }
  
  public function getIpProtocol()
  {
    return $this->ipProtocol;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setSourceIpRanges($sourceIpRanges)
  {
    $this->sourceIpRanges = $sourceIpRanges;
  }
  
  public function getSourceIpRanges()
  {
    return $this->sourceIpRanges;
  }
  
  public function setSourcePorts($sourcePorts)
  {
    $this->sourcePorts = $sourcePorts;
  }
  
  public function getSourcePorts()
  {
    return $this->sourcePorts;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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
}


class_alias(ExternalAccessRule::class, 'Google_Service_VMwareEngine_ExternalAccessRule');
