<?php


namespace Google\Service\ToolResults;

class RoboScriptExecution extends \Google\Model
{
  
  public $successfulActions;
  
  public $totalActions;

  
  public function setSuccessfulActions($successfulActions)
  {
    $this->successfulActions = $successfulActions;
  }
  
  public function getSuccessfulActions()
  {
    return $this->successfulActions;
  }
  
  public function setTotalActions($totalActions)
  {
    $this->totalActions = $totalActions;
  }
  
  public function getTotalActions()
  {
    return $this->totalActions;
  }
}


class_alias(RoboScriptExecution::class, 'Google_Service_ToolResults_RoboScriptExecution');
