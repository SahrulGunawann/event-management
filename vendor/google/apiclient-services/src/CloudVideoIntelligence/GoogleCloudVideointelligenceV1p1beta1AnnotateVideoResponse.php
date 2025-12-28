<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p1beta1AnnotateVideoResponse extends \Google\Collection
{
  protected $collection_key = 'annotationResults';
  protected $annotationResultsType = GoogleCloudVideointelligenceV1p1beta1VideoAnnotationResults::class;
  protected $annotationResultsDataType = 'array';

  
  public function setAnnotationResults($annotationResults)
  {
    $this->annotationResults = $annotationResults;
  }
  
  public function getAnnotationResults()
  {
    return $this->annotationResults;
  }
}


class_alias(GoogleCloudVideointelligenceV1p1beta1AnnotateVideoResponse::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p1beta1AnnotateVideoResponse');
