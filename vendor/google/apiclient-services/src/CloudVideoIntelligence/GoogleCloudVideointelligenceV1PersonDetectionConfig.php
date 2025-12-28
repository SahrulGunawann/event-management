<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1PersonDetectionConfig extends \Google\Model
{
  
  public $includeAttributes;
  
  public $includeBoundingBoxes;
  
  public $includePoseLandmarks;

  
  public function setIncludeAttributes($includeAttributes)
  {
    $this->includeAttributes = $includeAttributes;
  }
  
  public function getIncludeAttributes()
  {
    return $this->includeAttributes;
  }
  
  public function setIncludeBoundingBoxes($includeBoundingBoxes)
  {
    $this->includeBoundingBoxes = $includeBoundingBoxes;
  }
  
  public function getIncludeBoundingBoxes()
  {
    return $this->includeBoundingBoxes;
  }
  
  public function setIncludePoseLandmarks($includePoseLandmarks)
  {
    $this->includePoseLandmarks = $includePoseLandmarks;
  }
  
  public function getIncludePoseLandmarks()
  {
    return $this->includePoseLandmarks;
  }
}


class_alias(GoogleCloudVideointelligenceV1PersonDetectionConfig::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1PersonDetectionConfig');
