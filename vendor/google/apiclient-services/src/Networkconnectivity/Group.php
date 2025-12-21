<?php


namespace Google\Service\Networkconnectivity;

class Group extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ACCEPTING = 'ACCEPTING';
  
  public const STATE_REJECTING = 'REJECTING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_OBSOLETE = 'OBSOLETE';
  
  public const STATE_FAILED = 'FAILED';
  protected $autoAcceptType = AutoAccept::class;
  protected $autoAcceptDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $labels;
  
  public $name;
  
  public $routeTable;
  
  public $state;
  
  public $uid;
  
  public $updateTime;

  
  public function setAutoAccept(AutoAccept $autoAccept)
  {
    $this->autoAccept = $autoAccept;
  }
  
  public function getAutoAccept()
  {
    return $this->autoAccept;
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
  
  public function setRouteTable($routeTable)
  {
    $this->routeTable = $routeTable;
  }
  
  public function getRouteTable()
  {
    return $this->routeTable;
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


class_alias(Group::class, 'Google_Service_Networkconnectivity_Group');
