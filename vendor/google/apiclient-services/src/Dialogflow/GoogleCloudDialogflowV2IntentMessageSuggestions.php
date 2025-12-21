<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2IntentMessageSuggestions extends \Google\Collection
{
  protected $collection_key = 'suggestions';
  protected $suggestionsType = GoogleCloudDialogflowV2IntentMessageSuggestion::class;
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


class_alias(GoogleCloudDialogflowV2IntentMessageSuggestions::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2IntentMessageSuggestions');
