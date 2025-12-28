<?php


namespace Google\Service\AIPlatformNotebooks;

class ReportInstanceInfoSystemRequest extends \Google\Model
{
  protected $eventType = Event::class;
  protected $eventDataType = '';
  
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


class_alias(ReportInstanceInfoSystemRequest::class, 'Google_Service_AIPlatformNotebooks_ReportInstanceInfoSystemRequest');
