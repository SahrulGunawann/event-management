<?php


namespace Google\Service\Compute;

class InstancesReportHostAsFaultyRequest extends \Google\Collection
{
  
  public const DISRUPTION_SCHEDULE_DISRUPTION_SCHEDULE_UNSPECIFIED = 'DISRUPTION_SCHEDULE_UNSPECIFIED';
  
  public const DISRUPTION_SCHEDULE_FUTURE = 'FUTURE';
  
  public const DISRUPTION_SCHEDULE_IMMEDIATE = 'IMMEDIATE';
  protected $collection_key = 'faultReasons';
  
  public $disruptionSchedule;
  protected $faultReasonsType = InstancesReportHostAsFaultyRequestFaultReason::class;
  protected $faultReasonsDataType = 'array';

  
  public function setDisruptionSchedule($disruptionSchedule)
  {
    $this->disruptionSchedule = $disruptionSchedule;
  }
  
  public function getDisruptionSchedule()
  {
    return $this->disruptionSchedule;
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


class_alias(InstancesReportHostAsFaultyRequest::class, 'Google_Service_Compute_InstancesReportHostAsFaultyRequest');
