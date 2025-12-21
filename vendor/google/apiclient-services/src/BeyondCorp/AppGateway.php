<?php


namespace Google\Service\BeyondCorp;

class AppGateway extends \Google\Collection
{
  
  public const HOST_TYPE_HOST_TYPE_UNSPECIFIED = 'HOST_TYPE_UNSPECIFIED';
  
  public const HOST_TYPE_GCP_REGIONAL_MIG = 'GCP_REGIONAL_MIG';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_CREATED = 'CREATED';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_DOWN = 'DOWN';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TCP_PROXY = 'TCP_PROXY';
  protected $collection_key = 'allocatedConnections';
  protected $allocatedConnectionsType = AllocatedConnection::class;
  protected $allocatedConnectionsDataType = 'array';
  
  public $createTime;
  
  public $displayName;
  
  public $hostType;
  
  public $labels;
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $type;
  
  public $uid;
  
  public $updateTime;
  
  public $uri;

  
  public function setAllocatedConnections($allocatedConnections)
  {
    $this->allocatedConnections = $allocatedConnections;
  }
  
  public function getAllocatedConnections()
  {
    return $this->allocatedConnections;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHostType($hostType)
  {
    $this->hostType = $hostType;
  }
  
  public function getHostType()
  {
    return $this->hostType;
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
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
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
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(AppGateway::class, 'Google_Service_BeyondCorp_AppGateway');
