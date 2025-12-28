<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchRequestBoostSpec extends \Google\Collection
{
  protected $collection_key = 'conditionBoostSpecs';
  protected $conditionBoostSpecsType = GoogleCloudDiscoveryengineV1SearchRequestBoostSpecConditionBoostSpec::class;
  protected $conditionBoostSpecsDataType = 'array';

  
  public function setConditionBoostSpecs($conditionBoostSpecs)
  {
    $this->conditionBoostSpecs = $conditionBoostSpecs;
  }
  
  public function getConditionBoostSpecs()
  {
    return $this->conditionBoostSpecs;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchRequestBoostSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchRequestBoostSpec');
