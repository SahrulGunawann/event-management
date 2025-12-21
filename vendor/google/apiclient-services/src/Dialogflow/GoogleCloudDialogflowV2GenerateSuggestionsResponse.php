<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2GenerateSuggestionsResponse extends \Google\Collection
{
  protected $collection_key = 'generatorSuggestionAnswers';
  protected $generatorSuggestionAnswersType = GoogleCloudDialogflowV2GenerateSuggestionsResponseGeneratorSuggestionAnswer::class;
  protected $generatorSuggestionAnswersDataType = 'array';
  
  public $latestMessage;

  
  public function setGeneratorSuggestionAnswers($generatorSuggestionAnswers)
  {
    $this->generatorSuggestionAnswers = $generatorSuggestionAnswers;
  }
  
  public function getGeneratorSuggestionAnswers()
  {
    return $this->generatorSuggestionAnswers;
  }
  
  public function setLatestMessage($latestMessage)
  {
    $this->latestMessage = $latestMessage;
  }
  
  public function getLatestMessage()
  {
    return $this->latestMessage;
  }
}


class_alias(GoogleCloudDialogflowV2GenerateSuggestionsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2GenerateSuggestionsResponse');
