<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchImportEvaluatedAnnotationsRequest extends \Google\Collection
{
  protected $collection_key = 'evaluatedAnnotations';
  protected $evaluatedAnnotationsType = GoogleCloudAiplatformV1EvaluatedAnnotation::class;
  protected $evaluatedAnnotationsDataType = 'array';

  
  public function setEvaluatedAnnotations($evaluatedAnnotations)
  {
    $this->evaluatedAnnotations = $evaluatedAnnotations;
  }
  
  public function getEvaluatedAnnotations()
  {
    return $this->evaluatedAnnotations;
  }
}


class_alias(GoogleCloudAiplatformV1BatchImportEvaluatedAnnotationsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchImportEvaluatedAnnotationsRequest');
