<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluatedAnnotation extends \Google\Collection
{
  
  public const TYPE_EVALUATED_ANNOTATION_TYPE_UNSPECIFIED = 'EVALUATED_ANNOTATION_TYPE_UNSPECIFIED';
  
  public const TYPE_TRUE_POSITIVE = 'TRUE_POSITIVE';
  
  public const TYPE_FALSE_POSITIVE = 'FALSE_POSITIVE';
  
  public const TYPE_FALSE_NEGATIVE = 'FALSE_NEGATIVE';
  protected $collection_key = 'predictions';
  
  public $dataItemPayload;
  protected $errorAnalysisAnnotationsType = GoogleCloudAiplatformV1ErrorAnalysisAnnotation::class;
  protected $errorAnalysisAnnotationsDataType = 'array';
  
  public $evaluatedDataItemViewId;
  protected $explanationsType = GoogleCloudAiplatformV1EvaluatedAnnotationExplanation::class;
  protected $explanationsDataType = 'array';
  
  public $groundTruths;
  
  public $predictions;
  
  public $type;

  
  public function setDataItemPayload($dataItemPayload)
  {
    $this->dataItemPayload = $dataItemPayload;
  }
  
  public function getDataItemPayload()
  {
    return $this->dataItemPayload;
  }
  
  public function setErrorAnalysisAnnotations($errorAnalysisAnnotations)
  {
    $this->errorAnalysisAnnotations = $errorAnalysisAnnotations;
  }
  
  public function getErrorAnalysisAnnotations()
  {
    return $this->errorAnalysisAnnotations;
  }
  
  public function setEvaluatedDataItemViewId($evaluatedDataItemViewId)
  {
    $this->evaluatedDataItemViewId = $evaluatedDataItemViewId;
  }
  
  public function getEvaluatedDataItemViewId()
  {
    return $this->evaluatedDataItemViewId;
  }
  
  public function setExplanations($explanations)
  {
    $this->explanations = $explanations;
  }
  
  public function getExplanations()
  {
    return $this->explanations;
  }
  
  public function setGroundTruths($groundTruths)
  {
    $this->groundTruths = $groundTruths;
  }
  
  public function getGroundTruths()
  {
    return $this->groundTruths;
  }
  
  public function setPredictions($predictions)
  {
    $this->predictions = $predictions;
  }
  
  public function getPredictions()
  {
    return $this->predictions;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluatedAnnotation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluatedAnnotation');
