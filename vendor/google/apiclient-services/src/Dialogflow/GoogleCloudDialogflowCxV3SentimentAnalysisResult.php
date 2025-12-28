<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3SentimentAnalysisResult extends \Google\Model
{
  
  public $magnitude;
  
  public $score;

  
  public function setMagnitude($magnitude)
  {
    $this->magnitude = $magnitude;
  }
  
  public function getMagnitude()
  {
    return $this->magnitude;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudDialogflowCxV3SentimentAnalysisResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3SentimentAnalysisResult');
