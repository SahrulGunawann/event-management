<?php


namespace Google\Service\Compute;

class ReservationSubBlocksReportFaultyRequest extends \Google\Collection
{
  public const DISRUPTION_SCHEDULE_DISRUPTION_SCHEDULE_UNSPECIFIED = 'DISRUPTION_SCHEDULE_UNSPECIFIED';
  
  public const DISRUPTION_SCHEDULE_IMMEDIATE = 'IMMEDIATE';
  public const FAILURE_COMPONENT_FAILURE_COMPONENT_UNSPECIFIED = 'FAILURE_COMPONENT_UNSPECIFIED';
  
  public const FAILURE_COMPONENT_MULTIPLE_FAULTY_HOSTS = 'MULTIPLE_FAULTY_HOSTS';
  
  public const FAILURE_COMPONENT_NVLINK_SWITCH = 'NVLINK_SWITCH';
  protected $collection_key = 'faultReasons';
  
  public $disruptionSchedule;
  
  public $failureComponent;
  protected $faultReasonsType = ReservationSubBlocksReportFaultyRequestFaultReason::class;
  protected $faultReasonsDataType = 'array';

  
  public function setDisruptionSchedule($disruptionSchedule)
  {
    $this->disruptionSchedule = $disruptionSchedule;
  }
  
  public function getDisruptionSchedule()
  {
    return $this->disruptionSchedule;
  }
  
  public function setFailureComponent($failureComponent)
  {
    $this->failureComponent = $failureComponent;
  }
  
  public function getFailureComponent()
  {
    return $this->failureComponent;
  }
  
  public function setFaultReasons($faultReasons)
  {
    $this->faultReasons = $faultReasons;
  }
  
  public function getFaultReasons()
  {
    return $this->faultReasons;
  }
}


class_alias(ReservationSubBlocksReportFaultyRequest::class, 'Google_Service_Compute_ReservationSubBlocksReportFaultyRequest');
