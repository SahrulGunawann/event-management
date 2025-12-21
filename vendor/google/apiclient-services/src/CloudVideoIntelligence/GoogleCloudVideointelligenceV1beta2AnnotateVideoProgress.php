<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1beta2AnnotateVideoProgress extends \Google\Collection
{
  protected $collection_key = 'annotationProgress';
  protected $annotationProgressType = GoogleCloudVideointelligenceV1beta2VideoAnnotationProgress::class;
  protected $annotationProgressDataType = 'array';

  
  public function setAnnotationProgress($annotationProgress)
  {
    $this->annotationProgress = $annotationProgress;
  }
  
  public function getAnnotationProgress()
  {
    return $this->annotationProgress;
  }
}


class_alias(GoogleCloudVideointelligenceV1beta2AnnotateVideoProgress::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1beta2AnnotateVideoProgress');
