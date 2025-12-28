<?php


namespace Google\Service\VMwareEngine;

class Cluster extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_REPAIRING = 'REPAIRING';
  protected $collection_key = 'datastoreMountConfig';
  protected $autoscalingSettingsType = AutoscalingSettings::class;
  protected $autoscalingSettingsDataType = '';
  
  public $createTime;
  protected $datastoreMountConfigType = DatastoreMountConfig::class;
  protected $datastoreMountConfigDataType = 'array';
  
  public $management;
  
  public $name;
  protected $nodeTypeConfigsType = NodeTypeConfig::class;
  protected $nodeTypeConfigsDataType = 'map';
  
  public $state;
  protected $stretchedClusterConfigType = StretchedClusterConfig::class;
  protected $stretchedClusterConfigDataType = '';
  
  public $uid;
  
  public $updateTime;

  
  public function setAutoscalingSettings(AutoscalingSettings $autoscalingSettings)
  {
    $this->autoscalingSettings = $autoscalingSettings;
  }
  
  public function getAutoscalingSettings()
  {
    return $this->autoscalingSettings;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDatastoreMountConfig($datastoreMountConfig)
  {
    $this->datastoreMountConfig = $datastoreMountConfig;
  }
  
  public function getDatastoreMountConfig()
  {
    return $this->datastoreMountConfig;
  }
  
  public function setManagement($management)
  {
    $this->management = $management;
  }
  
  public function getManagement()
  {
    return $this->management;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeTypeConfigs($nodeTypeConfigs)
  {
    $this->nodeTypeConfigs = $nodeTypeConfigs;
  }
  
  public function getNodeTypeConfigs()
  {
    return $this->nodeTypeConfigs;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStretchedClusterConfig(StretchedClusterConfig $stretchedClusterConfig)
  {
    $this->stretchedClusterConfig = $stretchedClusterConfig;
  }
  
  public function getStretchedClusterConfig()
  {
    return $this->stretchedClusterConfig;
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


class_alias(Cluster::class, 'Google_Service_VMwareEngine_Cluster');
