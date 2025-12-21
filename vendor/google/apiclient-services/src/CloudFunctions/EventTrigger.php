<?php


namespace Google\Service\CloudFunctions;

class EventTrigger extends \Google\Collection
{
  
  public const RETRY_POLICY_RETRY_POLICY_UNSPECIFIED = 'RETRY_POLICY_UNSPECIFIED';
  
  public const RETRY_POLICY_RETRY_POLICY_DO_NOT_RETRY = 'RETRY_POLICY_DO_NOT_RETRY';
  
  public const RETRY_POLICY_RETRY_POLICY_RETRY = 'RETRY_POLICY_RETRY';
  protected $collection_key = 'eventFilters';
  
  public $channel;
  protected $eventFiltersType = EventFilter::class;
  protected $eventFiltersDataType = 'array';
  
  public $eventType;
  
  public $pubsubTopic;
  
  public $retryPolicy;
  
  public $service;
  
  public $serviceAccountEmail;
  
  public $trigger;
  
  public $triggerRegion;

  
  public function setChannel($channel)
  {
    $this->channel = $channel;
  }
  
  public function getChannel()
  {
    return $this->channel;
  }
  
  public function setEventFilters($eventFilters)
  {
    $this->eventFilters = $eventFilters;
  }
  
  public function getEventFilters()
  {
    return $this->eventFilters;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
  
  public function setRetryPolicy($retryPolicy)
  {
    $this->retryPolicy = $retryPolicy;
  }
  
  public function getRetryPolicy()
  {
    return $this->retryPolicy;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
  
  public function setTrigger($trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
  
  public function setTriggerRegion($triggerRegion)
  {
    $this->triggerRegion = $triggerRegion;
  }
  
  public function getTriggerRegion()
  {
    return $this->triggerRegion;
  }
}


class_alias(EventTrigger::class, 'Google_Service_CloudFunctions_EventTrigger');
