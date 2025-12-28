<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageRbmText extends \Google\Collection
{
  protected $collection_key = 'rbmSuggestion';
  protected $rbmSuggestionType = GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestion::class;
  protected $rbmSuggestionDataType = 'array';
  
  public $text;

  
  public function setRbmSuggestion($rbmSuggestion)
  {
    $this->rbmSuggestion = $rbmSuggestion;
  }
  
  public function getRbmSuggestion()
  {
    return $this->rbmSuggestion;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageRbmText::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageRbmText');
