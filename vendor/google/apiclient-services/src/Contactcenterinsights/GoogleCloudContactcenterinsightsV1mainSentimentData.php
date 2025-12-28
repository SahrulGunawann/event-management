<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainSentimentData extends \Google\Model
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


class_alias(GoogleCloudContactcenterinsightsV1mainSentimentData::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainSentimentData');
