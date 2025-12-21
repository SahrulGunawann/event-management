<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ObjectDetectionConfig extends \Google\Model
{
  
  public $annotationSpecSet;
  
  public $extractionFrameRate;

  
  public function setAnnotationSpecSet($annotationSpecSet)
  {
    $this->annotationSpecSet = $annotationSpecSet;
  }
  
  public function getAnnotationSpecSet()
  {
    return $this->annotationSpecSet;
  }
  public function setExtractionFrameRate($extractionFrameRate)
  {
    $this->extractionFrameRate = $extractionFrameRate;
  }
  public function getExtractionFrameRate()
  {
    return $this->extractionFrameRate;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ObjectDetectionConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ObjectDetectionConfig');
