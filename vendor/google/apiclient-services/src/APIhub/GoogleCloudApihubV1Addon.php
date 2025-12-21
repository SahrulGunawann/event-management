<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Addon extends \Google\Model
{
  
  public const DATA_SOURCE_DATA_SOURCE_UNSPECIFIED = 'DATA_SOURCE_UNSPECIFIED';
  
  public const DATA_SOURCE_PLUGIN_INSTANCE = 'PLUGIN_INSTANCE';
  
  public const DATA_SOURCE_ALL_DATA = 'ALL_DATA';
  
  public const STATE_ADDON_STATE_UNSPECIFIED = 'ADDON_STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_INACTIVE = 'INACTIVE';
  protected $configType = GoogleCloudApihubV1AddonConfig::class;
  protected $configDataType = '';
  
  public $createTime;
  
  public $dataSource;
  
  public $description;
  
  public $displayName;
  
  public $name;
  
  public $state;
  
  public $updateTime;

  
  public function setConfig(GoogleCloudApihubV1AddonConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(GoogleCloudApihubV1Addon::class, 'Google_Service_APIhub_GoogleCloudApihubV1Addon');
