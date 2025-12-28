<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchRequestBoostSpec extends \Google\Collection
{
  protected $collection_key = 'conditionBoostSpecs';
  protected $conditionBoostSpecsType = GoogleCloudDiscoveryengineV1betaSearchRequestBoostSpecConditionBoostSpec::class;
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


class_alias(GoogleCloudDiscoveryengineV1betaSearchRequestBoostSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchRequestBoostSpec');
