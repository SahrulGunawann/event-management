<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswer extends \Google\Model
{
  
  public $answerText;
  protected $faqSourceType = GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswerFaqSource::class;
  protected $faqSourceDataType = '';
  protected $generativeSourceType = GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswerGenerativeSource::class;
  protected $generativeSourceDataType = '';

  
  public function setAnswerText($answerText)
  {
    $this->answerText = $answerText;
  }
  
  public function getAnswerText()
  {
    return $this->answerText;
  }
  
  public function setFaqSource(GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswerFaqSource $faqSource)
  {
    $this->faqSource = $faqSource;
  }
  
  public function getFaqSource()
  {
    return $this->faqSource;
  }
  
  public function setGenerativeSource(GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswerGenerativeSource $generativeSource)
  {
    $this->generativeSource = $generativeSource;
  }
  
  public function getGenerativeSource()
  {
    return $this->generativeSource;
  }
}


class_alias(GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswer::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2KnowledgeAssistAnswerKnowledgeAnswer');
