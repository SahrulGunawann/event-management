<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchRequestDisplaySpec extends \Google\Model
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


class_alias(GoogleCloudDiscoveryengineV1betaSearchRequestDisplaySpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchRequestDisplaySpec');
