<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAudienceEventTrigger extends \Google\Model
{
  
  public $eventName;
  
  public $logCondition;

  
  public function setEventName($eventName)
  {
    $this->eventName = $eventName;
  }
  
  public function getEventName()
  {
    return $this->eventName;
  }
  
  public function setLogCondition($logCondition)
  {
    $this->logCondition = $logCondition;
  }
  
  public function getLogCondition()
  {
    return $this->logCondition;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAudienceEventTrigger::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAudienceEventTrigger');
