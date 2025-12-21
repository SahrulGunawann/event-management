<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p3beta1TextFrame extends \Google\Model
{
  protected $rotatedBoundingBoxType = GoogleCloudVideointelligenceV1p3beta1NormalizedBoundingPoly::class;
  protected $rotatedBoundingBoxDataType = '';
  
  public $timeOffset;

  
  public function setRotatedBoundingBox(GoogleCloudVideointelligenceV1p3beta1NormalizedBoundingPoly $rotatedBoundingBox)
  {
    $this->rotatedBoundingBox = $rotatedBoundingBox;
  }
  
  public function getRotatedBoundingBox()
  {
    return $this->rotatedBoundingBox;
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


class_alias(GoogleCloudVideointelligenceV1p3beta1TextFrame::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p3beta1TextFrame');
