<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswerFaqSource extends \Google\Model
{
  
  public $question;

  
  public function setQuestion($question)
  {
    $this->question = $question;
  }
  
  public function getQuestion()
  {
    return $this->question;
  }
}


class_alias(GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswerFaqSource::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswerFaqSource');
