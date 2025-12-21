<?php


namespace Google\Service\NetAppFiles;

class HostGroup extends \Google\Collection
{
  
  public const OS_TYPE_OS_TYPE_UNSPECIFIED = 'OS_TYPE_UNSPECIFIED';
  
  public const OS_TYPE_LINUX = 'LINUX';
  
  public const OS_TYPE_WINDOWS = 'WINDOWS';
  
  public const OS_TYPE_ESXI = 'ESXI';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_ISCSI_INITIATOR = 'ISCSI_INITIATOR';
  protected $collection_key = 'hosts';
  
  public $createTime;
  
  public $description;
  
  public $hosts;
  
  public $labels;
  
  public $name;
  
  public $osType;
  
  public $state;
  
  public $type;

  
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
  
  public function setHosts($hosts)
  {
    $this->hosts = $hosts;
  }
  
  public function getHosts()
  {
    return $this->hosts;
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
  
  public function setOsType($osType)
  {
    $this->osType = $osType;
  }
  
  public function getOsType()
  {
    return $this->osType;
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
}


class_alias(HostGroup::class, 'Google_Service_NetAppFiles_HostGroup');
