<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1SuggestKnowledgeAssistResponse extends \Google\Model
{
  
  public $contextSize;
  protected $knowledgeAssistAnswerType = GoogleCloudDialogflowV2beta1KnowledgeAssistAnswer::class;
  protected $knowledgeAssistAnswerDataType = '';
  
  public $latestMessage;

  
  public function setContextSize($contextSize)
  {
    $this->contextSize = $contextSize;
  }
  
  public function getContextSize()
  {
    return $this->contextSize;
  }
  
  public function setKnowledgeAssistAnswer(GoogleCloudDialogflowV2beta1KnowledgeAssistAnswer $knowledgeAssistAnswer)
  {
    $this->knowledgeAssistAnswer = $knowledgeAssistAnswer;
  }
  
  public function getKnowledgeAssistAnswer()
  {
    return $this->knowledgeAssistAnswer;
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


class_alias(GoogleCloudDialogflowV2beta1SuggestKnowledgeAssistResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1SuggestKnowledgeAssistResponse');
