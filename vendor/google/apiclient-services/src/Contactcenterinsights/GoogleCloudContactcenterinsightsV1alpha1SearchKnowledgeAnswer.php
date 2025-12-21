<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1SearchKnowledgeAnswer extends \Google\Collection
{
  protected $collection_key = 'answerSources';
  
  public $answer;
  
  public $answerRecord;
  protected $answerSourcesType = GoogleCloudContactcenterinsightsV1alpha1SearchKnowledgeAnswerAnswerSource::class;
  protected $answerSourcesDataType = 'array';
  
  public $answerType;
  
  public $confidenceScore;

  
  public function setAnswer($answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
  
  public function setAnswerRecord($answerRecord)
  {
    $this->answerRecord = $answerRecord;
  }
  
  public function getAnswerRecord()
  {
    return $this->answerRecord;
  }
  
  public function setAnswerSources($answerSources)
  {
    $this->answerSources = $answerSources;
  }
  
  public function getAnswerSources()
  {
    return $this->answerSources;
  }
  
  public function setAnswerType($answerType)
  {
    $this->answerType = $answerType;
  }
  
  public function getAnswerType()
  {
    return $this->answerType;
  }
  
  public function setConfidenceScore($confidenceScore)
  {
    $this->confidenceScore = $confidenceScore;
  }
  
  public function getConfidenceScore()
  {
    return $this->confidenceScore;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1SearchKnowledgeAnswer::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1SearchKnowledgeAnswer');
