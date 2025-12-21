<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1SuggestSmartRepliesResponse extends \Google\Collection
{
  protected $collection_key = 'smartReplyAnswers';
  
  public $contextSize;
  
  public $latestMessage;
  protected $smartReplyAnswersType = GoogleCloudDialogflowV2beta1SmartReplyAnswer::class;
  protected $smartReplyAnswersDataType = 'array';

  
  public function setContextSize($contextSize)
  {
    $this->contextSize = $contextSize;
  }
  
  public function getContextSize()
  {
    return $this->contextSize;
  }
  
  public function setLatestMessage($latestMessage)
  {
    $this->latestMessage = $latestMessage;
  }
  
  public function getLatestMessage()
  {
    return $this->latestMessage;
  }
  
  public function setSmartReplyAnswers($smartReplyAnswers)
  {
    $this->smartReplyAnswers = $smartReplyAnswers;
  }
  
  public function getSmartReplyAnswers()
  {
    return $this->smartReplyAnswers;
  }
}


class_alias(GoogleCloudDialogflowV2beta1SuggestSmartRepliesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1SuggestSmartRepliesResponse');
