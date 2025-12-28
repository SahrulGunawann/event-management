<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseKnowledgeAnswer extends \Google\Model
{
  
  public $answerText;
  protected $faqSourceType = GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseKnowledgeAnswerFaqSource::class;
  protected $faqSourceDataType = '';
  protected $generativeSourceType = GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseKnowledgeAnswerGenerativeSource::class;
  protected $generativeSourceDataType = '';
  protected $intentMatchingSourceType = GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseKnowledgeAnswerIntentMatchingSource::class;
  protected $intentMatchingSourceDataType = '';
  
  public $matchConfidence;

  
  public function setAnswerText($answerText)
  {
    $this->answerText = $answerText;
  }
  
  public function getAnswerText()
  {
    return $this->answerText;
  }
  
  public function setFaqSource(GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseKnowledgeAnswerFaqSource $faqSource)
  {
    $this->faqSource = $faqSource;
  }
  
  public function getFaqSource()
  {
    return $this->faqSource;
  }
  
  public function setGenerativeSource(GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseKnowledgeAnswerGenerativeSource $generativeSource)
  {
    $this->generativeSource = $generativeSource;
  }
  
  public function getGenerativeSource()
  {
    return $this->generativeSource;
  }
  
  public function setIntentMatchingSource(GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseKnowledgeAnswerIntentMatchingSource $intentMatchingSource)
  {
    $this->intentMatchingSource = $intentMatchingSource;
  }
  
  public function getIntentMatchingSource()
  {
    return $this->intentMatchingSource;
  }
  
  public function setMatchConfidence($matchConfidence)
  {
    $this->matchConfidence = $matchConfidence;
  }
  
  public function getMatchConfidence()
  {
    return $this->matchConfidence;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseKnowledgeAnswer::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1GetKnowledgeAssistResponseKnowledgeAnswer');
