<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1VideoClassificationAnnotation extends \Google\Model
{
  protected $annotationSpecType = GoogleCloudDatalabelingV1beta1AnnotationSpec::class;
  protected $annotationSpecDataType = '';
  protected $timeSegmentType = GoogleCloudDatalabelingV1beta1TimeSegment::class;
  protected $timeSegmentDataType = '';

  
  public function setAnnotationSpec(GoogleCloudDatalabelingV1beta1AnnotationSpec $annotationSpec)
  {
    $this->annotationSpec = $annotationSpec;
  }
  
  public function getAnnotationSpec()
  {
    return $this->annotationSpec;
  }
  
  public function setTimeSegment(GoogleCloudDatalabelingV1beta1TimeSegment $timeSegment)
  {
    $this->timeSegment = $timeSegment;
  }
  
  public function getTimeSegment()
  {
    return $this->timeSegment;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1VideoClassificationAnnotation::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1VideoClassificationAnnotation');
