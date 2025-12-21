<?php


namespace Google\Service\BigtableAdmin;

class Frame extends \Google\Model
{
  
  public $targetName;
  
  public $workflowGuid;
  
  public $zoneId;

  
  public function setTargetName($targetName)
  {
    $this->targetName = $targetName;
  }
  
  public function getTargetName()
  {
    return $this->targetName;
  }
  
  public function setWorkflowGuid($workflowGuid)
  {
    $this->workflowGuid = $workflowGuid;
  }
  
  public function getWorkflowGuid()
  {
    return $this->workflowGuid;
  }
  
  public function setZoneId($zoneId)
  {
    $this->zoneId = $zoneId;
  }
  
  public function getZoneId()
  {
    return $this->zoneId;
  }
}


class_alias(Frame::class, 'Google_Service_BigtableAdmin_Frame');
