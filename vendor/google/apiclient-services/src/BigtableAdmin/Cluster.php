<?php


namespace Google\Service\BigtableAdmin;

class Cluster extends \Google\Model
{
  
  public const DEFAULT_STORAGE_TYPE_STORAGE_TYPE_UNSPECIFIED = 'STORAGE_TYPE_UNSPECIFIED';
  
  public const DEFAULT_STORAGE_TYPE_SSD = 'SSD';
  
  public const DEFAULT_STORAGE_TYPE_HDD = 'HDD';
  
  public const NODE_SCALING_FACTOR_NODE_SCALING_FACTOR_UNSPECIFIED = 'NODE_SCALING_FACTOR_UNSPECIFIED';
  
  public const NODE_SCALING_FACTOR_NODE_SCALING_FACTOR_1X = 'NODE_SCALING_FACTOR_1X';
  
  public const NODE_SCALING_FACTOR_NODE_SCALING_FACTOR_2X = 'NODE_SCALING_FACTOR_2X';
  
  public const STATE_STATE_NOT_KNOWN = 'STATE_NOT_KNOWN';
  
  public const STATE_READY = 'READY';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_RESIZING = 'RESIZING';
  
  public const STATE_DISABLED = 'DISABLED';
  protected $clusterConfigType = ClusterConfig::class;
  protected $clusterConfigDataType = '';
  
  public $defaultStorageType;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  
  public $location;
  
  public $name;
  
  public $nodeScalingFactor;
  
  public $serveNodes;
  
  public $state;

  
  public function setClusterConfig(ClusterConfig $clusterConfig)
  {
    $this->clusterConfig = $clusterConfig;
  }
  
  public function getClusterConfig()
  {
    return $this->clusterConfig;
  }
  
  public function setDefaultStorageType($defaultStorageType)
  {
    $this->defaultStorageType = $defaultStorageType;
  }
  
  public function getDefaultStorageType()
  {
    return $this->defaultStorageType;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeScalingFactor($nodeScalingFactor)
  {
    $this->nodeScalingFactor = $nodeScalingFactor;
  }
  
  public function getNodeScalingFactor()
  {
    return $this->nodeScalingFactor;
  }
  
  public function setServeNodes($serveNodes)
  {
    $this->serveNodes = $serveNodes;
  }
  
  public function getServeNodes()
  {
    return $this->serveNodes;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Cluster::class, 'Google_Service_BigtableAdmin_Cluster');
