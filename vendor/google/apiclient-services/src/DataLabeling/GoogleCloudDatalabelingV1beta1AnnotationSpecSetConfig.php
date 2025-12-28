<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1AnnotationSpecSetConfig extends \Google\Model
{
  
  public $allowMultiLabel;
  
  public $annotationSpecSet;

  
  public function setAllowMultiLabel($allowMultiLabel)
  {
    $this->allowMultiLabel = $allowMultiLabel;
  }
  
  public function getAllowMultiLabel()
  {
    return $this->allowMultiLabel;
  }
  
  public function setAnnotationSpecSet($annotationSpecSet)
  {
    $this->annotationSpecSet = $annotationSpecSet;
  }
  
  public function getAnnotationSpecSet()
  {
    return $this->annotationSpecSet;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1AnnotationSpecSetConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1AnnotationSpecSetConfig');
