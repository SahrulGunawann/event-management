<?php


namespace Google\Service\SecurityCommandCenter;

class ListEffectiveEventThreatDetectionCustomModulesResponse extends \Google\Collection
{
  protected $collection_key = 'effectiveEventThreatDetectionCustomModules';
  protected $effectiveEventThreatDetectionCustomModulesType = EffectiveEventThreatDetectionCustomModule::class;
  protected $effectiveEventThreatDetectionCustomModulesDataType = 'array';
  
  public $nextPageToken;

  
  public function setEffectiveEventThreatDetectionCustomModules($effectiveEventThreatDetectionCustomModules)
  {
    $this->effectiveEventThreatDetectionCustomModules = $effectiveEventThreatDetectionCustomModules;
  }
  
  public function getEffectiveEventThreatDetectionCustomModules()
  {
    return $this->effectiveEventThreatDetectionCustomModules;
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


class_alias(ListEffectiveEventThreatDetectionCustomModulesResponse::class, 'Google_Service_SecurityCommandCenter_ListEffectiveEventThreatDetectionCustomModulesResponse');
