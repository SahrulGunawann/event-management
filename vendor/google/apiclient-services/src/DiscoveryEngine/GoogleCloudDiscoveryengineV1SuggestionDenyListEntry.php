<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SuggestionDenyListEntry extends \Google\Model
{
  
  public const MATCH_OPERATOR_MATCH_OPERATOR_UNSPECIFIED = 'MATCH_OPERATOR_UNSPECIFIED';
  
  public const MATCH_OPERATOR_EXACT_MATCH = 'EXACT_MATCH';
  
  public const MATCH_OPERATOR_CONTAINS = 'CONTAINS';
  
  public $blockPhrase;
  
  public $matchOperator;

  
  public function setBlockPhrase($blockPhrase)
  {
    $this->blockPhrase = $blockPhrase;
  }
  
  public function getBlockPhrase()
  {
    return $this->blockPhrase;
  }
  
  public function setMatchOperator($matchOperator)
  {
    $this->matchOperator = $matchOperator;
  }
  
  public function getMatchOperator()
  {
    return $this->matchOperator;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SuggestionDenyListEntry::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SuggestionDenyListEntry');
