<?php


namespace Google\Service\Compute;

class InstancesReportHostAsFaultyRequestFaultReason extends \Google\Model
{
  
  public const BEHAVIOR_BEHAVIOR_UNSPECIFIED = 'BEHAVIOR_UNSPECIFIED';
  public const BEHAVIOR_PERFORMANCE = 'PERFORMANCE';
  public const BEHAVIOR_SILENT_DATA_CORRUPTION = 'SILENT_DATA_CORRUPTION';
  public const BEHAVIOR_UNRECOVERABLE_GPU_ERROR = 'UNRECOVERABLE_GPU_ERROR';
  
  public $behavior;
  
  public $description;

  
  public function setBehavior($behavior)
  {
    $this->behavior = $behavior;
  }
  
  public function getBehavior()
  {
    return $this->behavior;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(InstancesReportHostAsFaultyRequestFaultReason::class, 'Google_Service_Compute_InstancesReportHostAsFaultyRequestFaultReason');
