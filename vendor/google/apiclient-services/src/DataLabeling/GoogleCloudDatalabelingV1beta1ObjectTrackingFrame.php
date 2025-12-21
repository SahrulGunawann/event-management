<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ObjectTrackingFrame extends \Google\Model
{
  protected $boundingPolyType = GoogleCloudDatalabelingV1beta1BoundingPoly::class;
  protected $boundingPolyDataType = '';
  protected $normalizedBoundingPolyType = GoogleCloudDatalabelingV1beta1NormalizedBoundingPoly::class;
  protected $normalizedBoundingPolyDataType = '';
  
  public $timeOffset;

  
  public function setBoundingPoly(GoogleCloudDatalabelingV1beta1BoundingPoly $boundingPoly)
  {
    $this->boundingPoly = $boundingPoly;
  }
  
  public function getBoundingPoly()
  {
    return $this->boundingPoly;
  }
  
  public function setNormalizedBoundingPoly(GoogleCloudDatalabelingV1beta1NormalizedBoundingPoly $normalizedBoundingPoly)
  {
    $this->normalizedBoundingPoly = $normalizedBoundingPoly;
  }
  
  public function getNormalizedBoundingPoly()
  {
    return $this->normalizedBoundingPoly;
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


class_alias(GoogleCloudDatalabelingV1beta1ObjectTrackingFrame::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ObjectTrackingFrame');
