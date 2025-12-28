<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestQueryExpansionSpec extends \Google\Model
{
  
  public const CONDITION_CONDITION_UNSPECIFIED = 'CONDITION_UNSPECIFIED';
  
  public const CONDITION_DISABLED = 'DISABLED';
  
  public const CONDITION_AUTO = 'AUTO';
  
  public $condition;
  
  public $pinUnexpandedResults;

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setPinUnexpandedResults($pinUnexpandedResults)
  {
    $this->pinUnexpandedResults = $pinUnexpandedResults;
  }
  
  public function getPinUnexpandedResults()
  {
    return $this->pinUnexpandedResults;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestQueryExpansionSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestQueryExpansionSpec');
