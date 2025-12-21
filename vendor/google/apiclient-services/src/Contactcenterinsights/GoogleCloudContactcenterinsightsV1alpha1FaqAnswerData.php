<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1FaqAnswerData extends \Google\Model
{
  
  public $answer;
  
  public $confidenceScore;
  
  public $metadata;
  
  public $queryRecord;
  
  public $question;
  
  public $source;

  
  public function setAnswer($answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
  
  public function setConfidenceScore($confidenceScore)
  {
    $this->confidenceScore = $confidenceScore;
  }
  
  public function getConfidenceScore()
  {
    return $this->confidenceScore;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setQueryRecord($queryRecord)
  {
    $this->queryRecord = $queryRecord;
  }
  
  public function getQueryRecord()
  {
    return $this->queryRecord;
  }
  
  public function setQuestion($question)
  {
    $this->question = $question;
  }
  
  public function getQuestion()
  {
    return $this->question;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1FaqAnswerData::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1FaqAnswerData');
