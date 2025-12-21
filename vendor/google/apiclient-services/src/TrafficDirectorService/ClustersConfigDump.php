<?php


namespace Google\Service\TrafficDirectorService;

class ClustersConfigDump extends \Google\Collection
{
  protected $collection_key = 'staticClusters';
  protected $dynamicActiveClustersType = DynamicCluster::class;
  protected $dynamicActiveClustersDataType = 'array';
  protected $dynamicWarmingClustersType = DynamicCluster::class;
  protected $dynamicWarmingClustersDataType = 'array';
  protected $staticClustersType = StaticCluster::class;
  protected $staticClustersDataType = 'array';
  
  public $versionInfo;

  
  public function setDynamicActiveClusters($dynamicActiveClusters)
  {
    $this->dynamicActiveClusters = $dynamicActiveClusters;
  }
  
  public function getDynamicActiveClusters()
  {
    return $this->dynamicActiveClusters;
  }
  
  public function setDynamicWarmingClusters($dynamicWarmingClusters)
  {
    $this->dynamicWarmingClusters = $dynamicWarmingClusters;
  }
  
  public function getDynamicWarmingClusters()
  {
    return $this->dynamicWarmingClusters;
  }
  
  public function setStaticClusters($staticClusters)
  {
    $this->staticClusters = $staticClusters;
  }
  
  public function getStaticClusters()
  {
    return $this->staticClusters;
  }
  
  public function setVersionInfo($versionInfo)
  {
    $this->versionInfo = $versionInfo;
  }
  
  public function getVersionInfo()
  {
    return $this->versionInfo;
  }
}


class_alias(ClustersConfigDump::class, 'Google_Service_TrafficDirectorService_ClustersConfigDump');
