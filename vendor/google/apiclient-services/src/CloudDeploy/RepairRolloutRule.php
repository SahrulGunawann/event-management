<?php


namespace Google\Service\CloudDeploy;

class RepairRolloutRule extends \Google\Collection
{
  protected $collection_key = 'repairPhases';
  protected $conditionType = AutomationRuleCondition::class;
  protected $conditionDataType = '';
  
  public $id;
  
  public $jobs;
  
  public $phases;
  protected $repairPhasesType = RepairPhaseConfig::class;
  protected $repairPhasesDataType = 'array';

  
  public function setCondition(AutomationRuleCondition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setJobs($jobs)
  {
    $this->jobs = $jobs;
  }
  
  public function getJobs()
  {
    return $this->jobs;
  }
  
  public function setPhases($phases)
  {
    $this->phases = $phases;
  }
  
  public function getPhases()
  {
    return $this->phases;
  }
  
  public function setRepairPhases($repairPhases)
  {
    $this->repairPhases = $repairPhases;
  }
  
  public function getRepairPhases()
  {
    return $this->repairPhases;
  }
}


class_alias(RepairRolloutRule::class, 'Google_Service_CloudDeploy_RepairRolloutRule');
