<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestCrowdingSpec extends \Google\Model
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_DROP_CROWDED_RESULTS = 'DROP_CROWDED_RESULTS';
  
  public const MODE_DEMOTE_CROWDED_RESULTS_TO_END = 'DEMOTE_CROWDED_RESULTS_TO_END';
  
  public $field;
  
  public $maxCount;
  
  public $mode;

  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setMaxCount($maxCount)
  {
    $this->maxCount = $maxCount;
  }
  
  public function getMaxCount()
  {
    return $this->maxCount;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestCrowdingSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestCrowdingSpec');
