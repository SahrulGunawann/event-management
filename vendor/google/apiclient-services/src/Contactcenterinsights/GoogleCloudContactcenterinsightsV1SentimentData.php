<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1SentimentData extends \Google\Model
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


class_alias(GoogleCloudContactcenterinsightsV1SentimentData::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1SentimentData');
