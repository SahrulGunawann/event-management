<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1SuggestFaqAnswersResponse extends \Google\Collection
{
  protected $collection_key = 'faqAnswers';
  
  public $contextSize;
  protected $faqAnswersType = GoogleCloudDialogflowV2beta1FaqAnswer::class;
  protected $faqAnswersDataType = 'array';
  
  public $latestMessage;

  
  public function setContextSize($contextSize)
  {
    $this->contextSize = $contextSize;
  }
  
  public function getContextSize()
  {
    return $this->contextSize;
  }
  
  public function setFaqAnswers($faqAnswers)
  {
    $this->faqAnswers = $faqAnswers;
  }
  
  public function getFaqAnswers()
  {
    return $this->faqAnswers;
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


class_alias(GoogleCloudDialogflowV2beta1SuggestFaqAnswersResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1SuggestFaqAnswersResponse');
