<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1MuteConfig extends \Google\Model
{
  
  public const TYPE_MUTE_CONFIG_TYPE_UNSPECIFIED = 'MUTE_CONFIG_TYPE_UNSPECIFIED';
  
  public const TYPE_STATIC = 'STATIC';
  
  public const TYPE_DYNAMIC = 'DYNAMIC';
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $expiryTime;
  
  public $filter;
  
  public $mostRecentEditor;
  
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
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExpiryTime($expiryTime)
  {
    $this->expiryTime = $expiryTime;
  }
  
  public function getExpiryTime()
  {
    return $this->expiryTime;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setMostRecentEditor($mostRecentEditor)
  {
    $this->mostRecentEditor = $mostRecentEditor;
  }
  
  public function getMostRecentEditor()
  {
    return $this->mostRecentEditor;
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


class_alias(GoogleCloudSecuritycenterV1MuteConfig::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1MuteConfig');
