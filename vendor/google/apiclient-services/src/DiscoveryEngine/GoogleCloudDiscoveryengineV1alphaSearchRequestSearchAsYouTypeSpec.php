<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestSearchAsYouTypeSpec extends \Google\Model
{
  
  public const CONDITION_CONDITION_UNSPECIFIED = 'CONDITION_UNSPECIFIED';
  
  public const CONDITION_DISABLED = 'DISABLED';
  
  public const CONDITION_ENABLED = 'ENABLED';
  
  public const CONDITION_AUTO = 'AUTO';
  
  public $condition;

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestSearchAsYouTypeSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestSearchAsYouTypeSpec');
