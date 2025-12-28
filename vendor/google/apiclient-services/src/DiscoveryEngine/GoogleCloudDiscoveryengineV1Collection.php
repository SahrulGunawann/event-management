<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1Collection extends \Google\Model
{
  
  public $createTime;
  
  public $displayName;
  
  public $name;

  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDiscoveryengineV1Collection::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1Collection');
