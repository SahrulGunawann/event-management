<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1TextEntityExtractionAnnotation extends \Google\Model
{
  protected $annotationSpecType = GoogleCloudDatalabelingV1beta1AnnotationSpec::class;
  protected $annotationSpecDataType = '';
  protected $sequentialSegmentType = GoogleCloudDatalabelingV1beta1SequentialSegment::class;
  protected $sequentialSegmentDataType = '';

  
  public function setAnnotationSpec(GoogleCloudDatalabelingV1beta1AnnotationSpec $annotationSpec)
  {
    $this->annotationSpec = $annotationSpec;
  }
  
  public function getAnnotationSpec()
  {
    return $this->annotationSpec;
  }
  
  public function setSequentialSegment(GoogleCloudDatalabelingV1beta1SequentialSegment $sequentialSegment)
  {
    $this->sequentialSegment = $sequentialSegment;
  }
  
  public function getSequentialSegment()
  {
    return $this->sequentialSegment;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1TextEntityExtractionAnnotation::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1TextEntityExtractionAnnotation');
