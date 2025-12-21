<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p3beta1RecognizedCelebrity extends \Google\Model
{
  protected $celebrityType = GoogleCloudVideointelligenceV1p3beta1Celebrity::class;
  protected $celebrityDataType = '';
  
  public $confidence;

  
  public function setCelebrity(GoogleCloudVideointelligenceV1p3beta1Celebrity $celebrity)
  {
    $this->celebrity = $celebrity;
  }
  
  public function getCelebrity()
  {
    return $this->celebrity;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
}


class_alias(GoogleCloudVideointelligenceV1p3beta1RecognizedCelebrity::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p3beta1RecognizedCelebrity');
