<?php


namespace Google\Service\CloudDeploy;

class RepairRolloutOperation extends \Google\Collection
{
  protected $collection_key = 'repairPhases';
  
  public $currentRepairPhaseIndex;
  
  public $jobId;
  
  public $phaseId;
  protected $repairPhasesType = RepairPhase::class;
  protected $repairPhasesDataType = 'array';
  
  public $rollout;

  
  public function setCurrentRepairPhaseIndex($currentRepairPhaseIndex)
  {
    $this->currentRepairPhaseIndex = $currentRepairPhaseIndex;
  }
  
  public function getCurrentRepairPhaseIndex()
  {
    return $this->currentRepairPhaseIndex;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setPhaseId($phaseId)
  {
    $this->phaseId = $phaseId;
  }
  
  public function getPhaseId()
  {
    return $this->phaseId;
  }
  
  public function setRepairPhases($repairPhases)
  {
    $this->repairPhases = $repairPhases;
  }
  
  public function getRepairPhases()
  {
    return $this->repairPhases;
  }
  
  public function setRollout($rollout)
  {
    $this->rollout = $rollout;
  }
  
  public function getRollout()
  {
    return $this->rollout;
  }
}


class_alias(RepairRolloutOperation::class, 'Google_Service_CloudDeploy_RepairRolloutOperation');
