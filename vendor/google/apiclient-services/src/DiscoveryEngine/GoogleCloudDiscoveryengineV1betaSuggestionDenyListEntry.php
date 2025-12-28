<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSuggestionDenyListEntry extends \Google\Model
{
  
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


class_alias(GoogleCloudDiscoveryengineV1betaSuggestionDenyListEntry::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSuggestionDenyListEntry');
