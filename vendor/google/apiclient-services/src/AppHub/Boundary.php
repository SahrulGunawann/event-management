<?php


namespace Google\Service\AppHub;

class Boundary extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_AUTOMATIC = 'AUTOMATIC';
  
  public const TYPE_MANUAL = 'MANUAL';
  
  public const TYPE_MANAGED_AUTOMATIC = 'MANAGED_AUTOMATIC';
  
  public $createTime;
  
  public $crmNode;
  
  public $name;
  
  public $type;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCrmNode($crmNode)
  {
    $this->crmNode = $crmNode;
  }
  
  public function getCrmNode()
  {
    return $this->crmNode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(Boundary::class, 'Google_Service_AppHub_Boundary');
