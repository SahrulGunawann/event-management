<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1VideoObjectTrackingAnnotation extends \Google\Collection
{
  protected $collection_key = 'objectTrackingFrames';
  protected $annotationSpecType = GoogleCloudDatalabelingV1beta1AnnotationSpec::class;
  protected $annotationSpecDataType = '';
  protected $objectTrackingFramesType = GoogleCloudDatalabelingV1beta1ObjectTrackingFrame::class;
  protected $objectTrackingFramesDataType = 'array';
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
  
  public function setObjectTrackingFrames($objectTrackingFrames)
  {
    $this->objectTrackingFrames = $objectTrackingFrames;
  }
  
  public function getObjectTrackingFrames()
  {
    return $this->objectTrackingFrames;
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


class_alias(GoogleCloudDatalabelingV1beta1VideoObjectTrackingAnnotation::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1VideoObjectTrackingAnnotation');
