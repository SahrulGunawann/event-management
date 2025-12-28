<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p2beta1DetectedLandmark extends \Google\Model
{
  
  public $confidence;
  
  public $name;
  protected $pointType = GoogleCloudVideointelligenceV1p2beta1NormalizedVertex::class;
  protected $pointDataType = '';

  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPoint(GoogleCloudVideointelligenceV1p2beta1NormalizedVertex $point)
  {
    $this->point = $point;
  }
  
  public function getPoint()
  {
    return $this->point;
  }
}


class_alias(GoogleCloudVideointelligenceV1p2beta1DetectedLandmark::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p2beta1DetectedLandmark');
