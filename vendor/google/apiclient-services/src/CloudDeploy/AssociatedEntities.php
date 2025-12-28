<?php


namespace Google\Service\CloudDeploy;

class AssociatedEntities extends \Google\Collection
{
  protected $collection_key = 'gkeClusters';
  protected $anthosClustersType = AnthosCluster::class;
  protected $anthosClustersDataType = 'array';
  protected $gkeClustersType = GkeCluster::class;
  protected $gkeClustersDataType = 'array';

  
  public function setAnthosClusters($anthosClusters)
  {
    $this->anthosClusters = $anthosClusters;
  }
  
  public function getAnthosClusters()
  {
    return $this->anthosClusters;
  }
  
  public function setGkeClusters($gkeClusters)
  {
    $this->gkeClusters = $gkeClusters;
  }
  
  public function getGkeClusters()
  {
    return $this->gkeClusters;
  }
}


class_alias(AssociatedEntities::class, 'Google_Service_CloudDeploy_AssociatedEntities');
