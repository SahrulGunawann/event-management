<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ErrorAnalysisAnnotationAttributedItem extends \Google\Model
{
  
  public $annotationResourceName;
  
  public $distance;

  
  public function setAnnotationResourceName($annotationResourceName)
  {
    $this->annotationResourceName = $annotationResourceName;
  }
  
  public function getAnnotationResourceName()
  {
    return $this->annotationResourceName;
  }
  public function setDistance($distance)
  {
    $this->distance = $distance;
  }
  public function getDistance()
  {
    return $this->distance;
  }
}


class_alias(GoogleCloudAiplatformV1ErrorAnalysisAnnotationAttributedItem::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ErrorAnalysisAnnotationAttributedItem');
