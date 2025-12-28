<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTextExtractionAnnotation extends \Google\Model
{
  
  public $annotationSpecId;
  
  public $displayName;
  protected $textSegmentType = GoogleCloudAiplatformV1SchemaTextSegment::class;
  protected $textSegmentDataType = '';

  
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
  
  public function setTextSegment(GoogleCloudAiplatformV1SchemaTextSegment $textSegment)
  {
    $this->textSegment = $textSegment;
  }
  
  public function getTextSegment()
  {
    return $this->textSegment;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTextExtractionAnnotation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTextExtractionAnnotation');
