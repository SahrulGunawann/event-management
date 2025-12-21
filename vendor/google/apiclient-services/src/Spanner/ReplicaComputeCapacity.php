<?php


namespace Google\Service\Spanner;

class ReplicaComputeCapacity extends \Google\Model
{
  
  public $nodeCount;
  
  public $processingUnits;
  protected $replicaSelectionType = InstanceReplicaSelection::class;
  protected $replicaSelectionDataType = '';

  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
  
  public function setProcessingUnits($processingUnits)
  {
    $this->processingUnits = $processingUnits;
  }
  
  public function getProcessingUnits()
  {
    return $this->processingUnits;
  }
  
  public function setReplicaSelection(InstanceReplicaSelection $replicaSelection)
  {
    $this->replicaSelection = $replicaSelection;
  }
  
  public function getReplicaSelection()
  {
    return $this->replicaSelection;
  }
}


class_alias(ReplicaComputeCapacity::class, 'Google_Service_Spanner_ReplicaComputeCapacity');
