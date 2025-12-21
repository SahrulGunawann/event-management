<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ObjectTrackingConfig extends \Google\Model
{
  
  public $annotationSpecSet;
  
  public $clipLength;
  
  public $overlapLength;

  
  public function setAnnotationSpecSet($annotationSpecSet)
  {
    $this->annotationSpecSet = $annotationSpecSet;
  }
  
  public function getAnnotationSpecSet()
  {
    return $this->annotationSpecSet;
  }
  
  public function setClipLength($clipLength)
  {
    $this->clipLength = $clipLength;
  }
  
  public function getClipLength()
  {
    return $this->clipLength;
  }
  
  public function setOverlapLength($overlapLength)
  {
    $this->overlapLength = $overlapLength;
  }
  
  public function getOverlapLength()
  {
    return $this->overlapLength;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ObjectTrackingConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ObjectTrackingConfig');
