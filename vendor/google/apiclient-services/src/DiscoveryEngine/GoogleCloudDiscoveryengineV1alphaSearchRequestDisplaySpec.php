<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestDisplaySpec extends \Google\Model
{
  
  public const MATCH_HIGHLIGHTING_CONDITION_MATCH_HIGHLIGHTING_CONDITION_UNSPECIFIED = 'MATCH_HIGHLIGHTING_CONDITION_UNSPECIFIED';
  
  public const MATCH_HIGHLIGHTING_CONDITION_MATCH_HIGHLIGHTING_DISABLED = 'MATCH_HIGHLIGHTING_DISABLED';
  
  public const MATCH_HIGHLIGHTING_CONDITION_MATCH_HIGHLIGHTING_ENABLED = 'MATCH_HIGHLIGHTING_ENABLED';
  
  public $matchHighlightingCondition;

  
  public function setMatchHighlightingCondition($matchHighlightingCondition)
  {
    $this->matchHighlightingCondition = $matchHighlightingCondition;
  }
  
  public function getMatchHighlightingCondition()
  {
    return $this->matchHighlightingCondition;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestDisplaySpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestDisplaySpec');
