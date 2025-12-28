<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1Sentiment extends \Google\Model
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


class_alias(GoogleCloudDialogflowV2beta1Sentiment::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1Sentiment');
