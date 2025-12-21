<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p3beta1StreamingAnnotateVideoResponse extends \Google\Model
{
  protected $annotationResultsType = GoogleCloudVideointelligenceV1p3beta1StreamingVideoAnnotationResults::class;
  protected $annotationResultsDataType = '';
  
  public $annotationResultsUri;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';

  
  public function setAnnotationResults(GoogleCloudVideointelligenceV1p3beta1StreamingVideoAnnotationResults $annotationResults)
  {
    $this->annotationResults = $annotationResults;
  }
  
  public function getAnnotationResults()
  {
    return $this->annotationResults;
  }
  
  public function setAnnotationResultsUri($annotationResultsUri)
  {
    $this->annotationResultsUri = $annotationResultsUri;
  }
  
  public function getAnnotationResultsUri()
  {
    return $this->annotationResultsUri;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
}


class_alias(GoogleCloudVideointelligenceV1p3beta1StreamingAnnotateVideoResponse::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p3beta1StreamingAnnotateVideoResponse');
