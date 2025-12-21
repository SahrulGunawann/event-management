<?php


namespace Google\Service\BeyondCorp;

class Connector extends \Google\Model
{
  
  public $createTime;
  
  public $displayName;
  
  public $labels;
  
  public $name;
  protected $principalInfoType = PrincipalInfo::class;
  protected $principalInfoDataType = '';
  protected $resourceInfoType = ResourceInfo::class;
  protected $resourceInfoDataType = '';
  
  public $state;
  
  public $uid;
  
  public $updateTime;

  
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
  
  public function setPrincipalInfo(PrincipalInfo $principalInfo)
  {
    $this->principalInfo = $principalInfo;
  }
  
  public function getPrincipalInfo()
  {
    return $this->principalInfo;
  }
  
  public function setResourceInfo(ResourceInfo $resourceInfo)
  {
    $this->resourceInfo = $resourceInfo;
  }
  
  public function getResourceInfo()
  {
    return $this->resourceInfo;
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


class_alias(Connector::class, 'Google_Service_BeyondCorp_Connector');
