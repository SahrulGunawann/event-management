<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p2beta1FaceFrame extends \Google\Collection
{
  protected $collection_key = 'normalizedBoundingBoxes';
  protected $normalizedBoundingBoxesType = GoogleCloudVideointelligenceV1p2beta1NormalizedBoundingBox::class;
  protected $normalizedBoundingBoxesDataType = 'array';
  
  public $timeOffset;

  
  public function setNormalizedBoundingBoxes($normalizedBoundingBoxes)
  {
    $this->normalizedBoundingBoxes = $normalizedBoundingBoxes;
  }
  
  public function getNormalizedBoundingBoxes()
  {
    return $this->normalizedBoundingBoxes;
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


class_alias(GoogleCloudVideointelligenceV1p2beta1FaceFrame::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p2beta1FaceFrame');
