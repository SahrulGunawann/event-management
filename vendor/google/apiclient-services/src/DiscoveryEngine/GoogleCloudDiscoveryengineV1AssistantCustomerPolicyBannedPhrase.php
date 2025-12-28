<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantCustomerPolicyBannedPhrase extends \Google\Model
{
  
  public const MATCH_TYPE_BANNED_PHRASE_MATCH_TYPE_UNSPECIFIED = 'BANNED_PHRASE_MATCH_TYPE_UNSPECIFIED';
  
  public const MATCH_TYPE_SIMPLE_STRING_MATCH = 'SIMPLE_STRING_MATCH';
  
  public const MATCH_TYPE_WORD_BOUNDARY_STRING_MATCH = 'WORD_BOUNDARY_STRING_MATCH';
  
  public $ignoreDiacritics;
  
  public $matchType;
  
  public $phrase;

  
  public function setIgnoreDiacritics($ignoreDiacritics)
  {
    $this->ignoreDiacritics = $ignoreDiacritics;
  }
  
  public function getIgnoreDiacritics()
  {
    return $this->ignoreDiacritics;
  }
  
  public function setMatchType($matchType)
  {
    $this->matchType = $matchType;
  }
  
  public function getMatchType()
  {
    return $this->matchType;
  }
  
  public function setPhrase($phrase)
  {
    $this->phrase = $phrase;
  }
  
  public function getPhrase()
  {
    return $this->phrase;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistantCustomerPolicyBannedPhrase::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantCustomerPolicyBannedPhrase');
