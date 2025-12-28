<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaVideoActionRecognitionAnnotation extends \Google\Model
{
  
  public $annotationSpecId;
  
  public $displayName;
  protected $timeSegmentType = GoogleCloudAiplatformV1SchemaTimeSegment::class;
  protected $timeSegmentDataType = '';

  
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
  
  public function setTimeSegment(GoogleCloudAiplatformV1SchemaTimeSegment $timeSegment)
  {
    $this->timeSegment = $timeSegment;
  }
  
  public function getTimeSegment()
  {
    return $this->timeSegment;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaVideoActionRecognitionAnnotation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaVideoActionRecognitionAnnotation');
