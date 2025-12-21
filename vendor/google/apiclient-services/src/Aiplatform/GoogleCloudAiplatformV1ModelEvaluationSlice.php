<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelEvaluationSlice extends \Google\Model
{
  
  public $createTime;
  
  public $metrics;
  
  public $metricsSchemaUri;
  protected $modelExplanationType = GoogleCloudAiplatformV1ModelExplanation::class;
  protected $modelExplanationDataType = '';
  
  public $name;
  protected $sliceType = GoogleCloudAiplatformV1ModelEvaluationSliceSlice::class;
  protected $sliceDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setSlice(GoogleCloudAiplatformV1ModelEvaluationSliceSlice $slice)
  {
    $this->slice = $slice;
  }
  
  public function getSlice()
  {
    return $this->slice;
  }
}


class_alias(GoogleCloudAiplatformV1ModelEvaluationSlice::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelEvaluationSlice');
