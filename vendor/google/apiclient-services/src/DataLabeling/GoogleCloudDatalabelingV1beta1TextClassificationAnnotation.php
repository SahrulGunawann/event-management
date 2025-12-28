<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1TextClassificationAnnotation extends \Google\Model
{
  protected $annotationSpecType = GoogleCloudDatalabelingV1beta1AnnotationSpec::class;
  protected $annotationSpecDataType = '';

  
  public function setAnnotationSpec(GoogleCloudDatalabelingV1beta1AnnotationSpec $annotationSpec)
  {
    $this->annotationSpec = $annotationSpec;
  }
  
  public function getAnnotationSpec()
  {
    return $this->annotationSpec;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1TextClassificationAnnotation::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1TextClassificationAnnotation');
