<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1beta2ObjectTrackingFrame extends \Google\Model
{
  protected $normalizedBoundingBoxType = GoogleCloudVideointelligenceV1beta2NormalizedBoundingBox::class;
  protected $normalizedBoundingBoxDataType = '';
  
  public $timeOffset;

  
  public function setNormalizedBoundingBox(GoogleCloudVideointelligenceV1beta2NormalizedBoundingBox $normalizedBoundingBox)
  {
    $this->normalizedBoundingBox = $normalizedBoundingBox;
  }
  
  public function getNormalizedBoundingBox()
  {
    return $this->normalizedBoundingBox;
  }
  
  public function setTimeOffset($timeOffset)
  {
    $this->timeOffset = $timeOffset;
  }
  
  public function getTimeOffset()
  {
    return $this->timeOffset;
  }
}


class_alias(GoogleCloudVideointelligenceV1beta2ObjectTrackingFrame::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1beta2ObjectTrackingFrame');
