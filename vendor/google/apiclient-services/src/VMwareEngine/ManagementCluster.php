<?php


namespace Google\Service\VMwareEngine;

class ManagementCluster extends \Google\Model
{
  
  public $clusterId;
  protected $nodeTypeConfigsType = NodeTypeConfig::class;
  protected $nodeTypeConfigsDataType = 'map';
  protected $stretchedClusterConfigType = StretchedClusterConfig::class;
  protected $stretchedClusterConfigDataType = '';

  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setNodeTypeConfigs($nodeTypeConfigs)
  {
    $this->nodeTypeConfigs = $nodeTypeConfigs;
  }
  
  public function getNodeTypeConfigs()
  {
    return $this->nodeTypeConfigs;
  }
  
  public function setStretchedClusterConfig(StretchedClusterConfig $stretchedClusterConfig)
  {
    $this->stretchedClusterConfig = $stretchedClusterConfig;
  }
  
  public function getStretchedClusterConfig()
  {
    return $this->stretchedClusterConfig;
  }
}


class_alias(ManagementCluster::class, 'Google_Service_VMwareEngine_ManagementCluster');
