<?php


namespace Google\Service\Dataproc;

class ClusterToRepair extends \Google\Model
{
  
  public const CLUSTER_REPAIR_ACTION_CLUSTER_REPAIR_ACTION_UNSPECIFIED = 'CLUSTER_REPAIR_ACTION_UNSPECIFIED';
  
  public const CLUSTER_REPAIR_ACTION_REPAIR_ERROR_DUE_TO_UPDATE_CLUSTER = 'REPAIR_ERROR_DUE_TO_UPDATE_CLUSTER';
  
  public $clusterRepairAction;

  
  public function setClusterRepairAction($clusterRepairAction)
  {
    $this->clusterRepairAction = $clusterRepairAction;
  }
  
  public function getClusterRepairAction()
  {
    return $this->clusterRepairAction;
  }
}


class_alias(ClusterToRepair::class, 'Google_Service_Dataproc_ClusterToRepair');
