<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p2beta1AnnotateVideoProgress extends \Google\Collection
{
  protected $collection_key = 'annotationProgress';
  protected $annotationProgressType = GoogleCloudVideointelligenceV1p2beta1VideoAnnotationProgress::class;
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


class_alias(GoogleCloudVideointelligenceV1p2beta1AnnotateVideoProgress::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p2beta1AnnotateVideoProgress');
