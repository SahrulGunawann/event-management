<?php


namespace Google\Service\Dataproc;

class WorkflowTemplatePlacement extends \Google\Model
{
  protected $clusterSelectorType = ClusterSelector::class;
  protected $clusterSelectorDataType = '';
  protected $managedClusterType = ManagedCluster::class;
  protected $managedClusterDataType = '';

  
  public function setClusterSelector(ClusterSelector $clusterSelector)
  {
    $this->clusterSelector = $clusterSelector;
  }
  
  public function getClusterSelector()
  {
    return $this->clusterSelector;
  }
  
  public function setManagedCluster(ManagedCluster $managedCluster)
  {
    $this->managedCluster = $managedCluster;
  }
  
  public function getManagedCluster()
  {
    return $this->managedCluster;
  }
}


class_alias(WorkflowTemplatePlacement::class, 'Google_Service_Dataproc_WorkflowTemplatePlacement');
