<?php


namespace Google\Service\Compute;

class ReservationSubBlocksReportFaultyRequestFaultReason extends \Google\Model
{
  public const BEHAVIOR_FAULT_BEHAVIOR_UNSPECIFIED = 'FAULT_BEHAVIOR_UNSPECIFIED';
  
  public const BEHAVIOR_GPU_ERROR = 'GPU_ERROR';
  
  public const BEHAVIOR_PERFORMANCE = 'PERFORMANCE';
  
  public const BEHAVIOR_SILENT_DATA_CORRUPTION = 'SILENT_DATA_CORRUPTION';
  
  public const BEHAVIOR_SWITCH_FAILURE = 'SWITCH_FAILURE';
  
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


class_alias(ReservationSubBlocksReportFaultyRequestFaultReason::class, 'Google_Service_Compute_ReservationSubBlocksReportFaultyRequestFaultReason');
