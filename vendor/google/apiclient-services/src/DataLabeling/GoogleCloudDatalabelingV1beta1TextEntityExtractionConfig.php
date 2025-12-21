<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1TextEntityExtractionConfig extends \Google\Model
{
  
  public $annotationSpecSet;

  
  public function setAnnotationSpecSet($annotationSpecSet)
  {
    $this->annotationSpecSet = $annotationSpecSet;
  }
  
  public function getAnnotationSpecSet()
  {
    return $this->annotationSpecSet;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1TextEntityExtractionConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1TextEntityExtractionConfig');
