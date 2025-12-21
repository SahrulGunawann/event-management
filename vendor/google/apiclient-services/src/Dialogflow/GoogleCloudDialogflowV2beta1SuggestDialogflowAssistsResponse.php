<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1SuggestDialogflowAssistsResponse extends \Google\Collection
{
  protected $collection_key = 'dialogflowAssistAnswers';
  
  public $contextSize;
  protected $dialogflowAssistAnswersType = GoogleCloudDialogflowV2beta1DialogflowAssistAnswer::class;
  protected $dialogflowAssistAnswersDataType = 'array';
  
  public $latestMessage;

  
  public function setContextSize($contextSize)
  {
    $this->contextSize = $contextSize;
  }
  
  public function getContextSize()
  {
    return $this->contextSize;
  }
  
  public function setDialogflowAssistAnswers($dialogflowAssistAnswers)
  {
    $this->dialogflowAssistAnswers = $dialogflowAssistAnswers;
  }
  
  public function getDialogflowAssistAnswers()
  {
    return $this->dialogflowAssistAnswers;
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


class_alias(GoogleCloudDialogflowV2beta1SuggestDialogflowAssistsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1SuggestDialogflowAssistsResponse');
