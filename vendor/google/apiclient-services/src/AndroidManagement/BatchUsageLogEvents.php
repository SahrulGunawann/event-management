<?php


namespace Google\Service\AndroidManagement;

class BatchUsageLogEvents extends \Google\Collection
{
  protected $collection_key = 'usageLogEvents';
  
  public $device;
  
  public $retrievalTime;
  protected $usageLogEventsType = UsageLogEvent::class;
  protected $usageLogEventsDataType = 'array';
  
  public $user;

  
  public function setDevice($device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
  
  public function setRetrievalTime($retrievalTime)
  {
    $this->retrievalTime = $retrievalTime;
  }
  
  public function getRetrievalTime()
  {
    return $this->retrievalTime;
  }
  
  public function setUsageLogEvents($usageLogEvents)
  {
    $this->usageLogEvents = $usageLogEvents;
  }
  
  public function getUsageLogEvents()
  {
    return $this->usageLogEvents;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(BatchUsageLogEvents::class, 'Google_Service_AndroidManagement_BatchUsageLogEvents');
