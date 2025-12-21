<?php


namespace Google\Service\AIPlatformNotebooks;

class ReportInstanceEventRequest extends \Google\Model
{
  protected $eventType = Event::class;
  protected $eventDataType = '';
  public $event;
  
  public $vmId;

  
  public function setEvent(Event $event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setVmId($vmId)
  {
    $this->vmId = $vmId;
  }
  
  public function getVmId()
  {
    return $this->vmId;
  }
}


class_alias(ReportInstanceEventRequest::class, 'Google_Service_AIPlatformNotebooks_ReportInstanceEventRequest');
