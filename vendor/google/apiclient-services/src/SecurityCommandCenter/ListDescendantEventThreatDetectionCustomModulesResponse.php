<?php


namespace Google\Service\SecurityCommandCenter;

class ListDescendantEventThreatDetectionCustomModulesResponse extends \Google\Collection
{
  protected $collection_key = 'eventThreatDetectionCustomModules';
  protected $eventThreatDetectionCustomModulesType = EventThreatDetectionCustomModule::class;
  protected $eventThreatDetectionCustomModulesDataType = 'array';
  
  public $nextPageToken;

  
  public function setEventThreatDetectionCustomModules($eventThreatDetectionCustomModules)
  {
    $this->eventThreatDetectionCustomModules = $eventThreatDetectionCustomModules;
  }
  
  public function getEventThreatDetectionCustomModules()
  {
    return $this->eventThreatDetectionCustomModules;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListDescendantEventThreatDetectionCustomModulesResponse::class, 'Google_Service_SecurityCommandCenter_ListDescendantEventThreatDetectionCustomModulesResponse');
