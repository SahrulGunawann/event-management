<?php


namespace Google\Service\Dataflow;

class TopologyConfig extends \Google\Collection
{
  protected $collection_key = 'dataDiskAssignments';
  protected $computationsType = ComputationTopology::class;
  protected $computationsDataType = 'array';
  protected $dataDiskAssignmentsType = DataDiskAssignment::class;
  protected $dataDiskAssignmentsDataType = 'array';
  
  public $forwardingKeyBits;
  
  public $persistentStateVersion;
  
  public $userStageToComputationNameMap;

  
  public function setComputations($computations)
  {
    $this->computations = $computations;
  }
  
  public function getComputations()
  {
    return $this->computations;
  }
  
  public function setDataDiskAssignments($dataDiskAssignments)
  {
    $this->dataDiskAssignments = $dataDiskAssignments;
  }
  
  public function getDataDiskAssignments()
  {
    return $this->dataDiskAssignments;
  }
  
  public function setForwardingKeyBits($forwardingKeyBits)
  {
    $this->forwardingKeyBits = $forwardingKeyBits;
  }
  
  public function getForwardingKeyBits()
  {
    return $this->forwardingKeyBits;
  }
  
  public function setPersistentStateVersion($persistentStateVersion)
  {
    $this->persistentStateVersion = $persistentStateVersion;
  }
  
  public function getPersistentStateVersion()
  {
    return $this->persistentStateVersion;
  }
  
  public function setUserStageToComputationNameMap($userStageToComputationNameMap)
  {
    $this->userStageToComputationNameMap = $userStageToComputationNameMap;
  }
  
  public function getUserStageToComputationNameMap()
  {
    return $this->userStageToComputationNameMap;
  }
}


class_alias(TopologyConfig::class, 'Google_Service_Dataflow_TopologyConfig');
