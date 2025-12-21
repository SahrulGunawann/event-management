<?php


namespace Google\Service\AIPlatformNotebooks;

class Event extends \Google\Model
{
  
  public const TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const TYPE_IDLE = 'IDLE';
  
  public const TYPE_HEARTBEAT = 'HEARTBEAT';
  
  public const TYPE_HEALTH = 'HEALTH';
  
  public const TYPE_MAINTENANCE = 'MAINTENANCE';
  
  public const TYPE_METADATA_CHANGE = 'METADATA_CHANGE';
  
  public $details;
  
  public $reportTime;
  
  public $type;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Event::class, 'Google_Service_AIPlatformNotebooks_Event');
