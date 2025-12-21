<?php


namespace Google\Service\CloudDeploy;

class AutomationRolloutMetadata extends \Google\Collection
{
  protected $collection_key = 'repairAutomationRuns';
  
  public $advanceAutomationRuns;
  
  public $promoteAutomationRun;
  
  public $repairAutomationRuns;

  
  public function setAdvanceAutomationRuns($advanceAutomationRuns)
  {
    $this->advanceAutomationRuns = $advanceAutomationRuns;
  }
  
  public function getAdvanceAutomationRuns()
  {
    return $this->advanceAutomationRuns;
  }
  
  public function setPromoteAutomationRun($promoteAutomationRun)
  {
    $this->promoteAutomationRun = $promoteAutomationRun;
  }
  
  public function getPromoteAutomationRun()
  {
    return $this->promoteAutomationRun;
  }
  
  public function setRepairAutomationRuns($repairAutomationRuns)
  {
    $this->repairAutomationRuns = $repairAutomationRuns;
  }
  
  public function getRepairAutomationRuns()
  {
    return $this->repairAutomationRuns;
  }
}


class_alias(AutomationRolloutMetadata::class, 'Google_Service_CloudDeploy_AutomationRolloutMetadata');
