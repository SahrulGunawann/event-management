<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelEvaluation extends \Google\Collection
{
  protected $collection_key = 'sliceDimensions';
  
  public $annotationSchemaUri;
  
  public $createTime;
  
  public $dataItemSchemaUri;
  
  public $displayName;
  protected $explanationSpecsType = GoogleCloudAiplatformV1ModelEvaluationModelEvaluationExplanationSpec::class;
  protected $explanationSpecsDataType = 'array';
  
  public $metadata;
  
  public $metrics;
  
  public $metricsSchemaUri;
  protected $modelExplanationType = GoogleCloudAiplatformV1ModelExplanation::class;
  protected $modelExplanationDataType = '';
  
  public $name;
  
  public $sliceDimensions;

  
  public function setAnnotationSchemaUri($annotationSchemaUri)
  {
    $this->annotationSchemaUri = $annotationSchemaUri;
  }
  
  public function getAnnotationSchemaUri()
  {
    return $this->annotationSchemaUri;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataItemSchemaUri($dataItemSchemaUri)
  {
    $this->dataItemSchemaUri = $dataItemSchemaUri;
  }
  
  public function getDataItemSchemaUri()
  {
    return $this->dataItemSchemaUri;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExplanationSpecs($explanationSpecs)
  {
    $this->explanationSpecs = $explanationSpecs;
  }
  
  public function getExplanationSpecs()
  {
    return $this->explanationSpecs;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setMetricsSchemaUri($metricsSchemaUri)
  {
    $this->metricsSchemaUri = $metricsSchemaUri;
  }
  
  public function getMetricsSchemaUri()
  {
    return $this->metricsSchemaUri;
  }
  
  public function setModelExplanation(GoogleCloudAiplatformV1ModelExplanation $modelExplanation)
  {
    $this->modelExplanation = $modelExplanation;
  }
  
  public function getModelExplanation()
  {
    return $this->modelExplanation;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSliceDimensions($sliceDimensions)
  {
    $this->sliceDimensions = $sliceDimensions;
  }
  
  public function getSliceDimensions()
  {
    return $this->sliceDimensions;
  }
}


class_alias(GoogleCloudAiplatformV1ModelEvaluation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelEvaluation');
