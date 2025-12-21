<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ImportCompletionSuggestionsRequestInlineSource extends \Google\Collection
{
  protected $collection_key = 'suggestions';
  protected $suggestionsType = GoogleCloudDiscoveryengineV1CompletionSuggestion::class;
  protected $suggestionsDataType = 'array';

  
  public function setSuggestions($suggestions)
  {
    $this->suggestions = $suggestions;
  }
  
  public function getSuggestions()
  {
    return $this->suggestions;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ImportCompletionSuggestionsRequestInlineSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ImportCompletionSuggestionsRequestInlineSource');
