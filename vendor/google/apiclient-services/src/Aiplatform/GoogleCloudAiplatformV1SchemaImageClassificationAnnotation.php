<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaImageClassificationAnnotation extends \Google\Model
{
  
  public $annotationSpecId;
  
  public $displayName;

  
  public function setAnnotationSpecId($annotationSpecId)
  {
    $this->annotationSpecId = $annotationSpecId;
  }
  
  public function getAnnotationSpecId()
  {
    return $this->annotationSpecId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaImageClassificationAnnotation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaImageClassificationAnnotation');
