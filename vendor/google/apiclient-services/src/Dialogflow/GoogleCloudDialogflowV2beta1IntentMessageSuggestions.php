<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageSuggestions extends \Google\Collection
{
  protected $collection_key = 'suggestions';
  protected $suggestionsType = GoogleCloudDialogflowV2beta1IntentMessageSuggestion::class;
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


class_alias(GoogleCloudDialogflowV2beta1IntentMessageSuggestions::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageSuggestions');
