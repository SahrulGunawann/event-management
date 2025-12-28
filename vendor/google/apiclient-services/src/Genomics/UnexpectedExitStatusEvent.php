<?php


namespace Google\Service\Genomics;

class UnexpectedExitStatusEvent extends \Google\Model
{
  
  public $actionId;
  
  public $exitStatus;

  
  public function setActionId($actionId)
  {
    $this->actionId = $actionId;
  }
  
  public function getActionId()
  {
    return $this->actionId;
  }
  
  public function setExitStatus($exitStatus)
  {
    $this->exitStatus = $exitStatus;
  }
  
  public function getExitStatus()
  {
    return $this->exitStatus;
  }
}


class_alias(UnexpectedExitStatusEvent::class, 'Google_Service_Genomics_UnexpectedExitStatusEvent');
