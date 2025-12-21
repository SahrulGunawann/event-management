<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRubricConfig extends \Google\Model
{
  protected $predefinedRubricGenerationSpecType = GoogleCloudAiplatformV1EvaluationRunMetricPredefinedMetricSpec::class;
  protected $predefinedRubricGenerationSpecDataType = '';
  protected $rubricGenerationSpecType = GoogleCloudAiplatformV1EvaluationRunMetricRubricGenerationSpec::class;
  protected $rubricGenerationSpecDataType = '';
  
  public $rubricGroupKey;

  
  public function setPredefinedRubricGenerationSpec(GoogleCloudAiplatformV1EvaluationRunMetricPredefinedMetricSpec $predefinedRubricGenerationSpec)
  {
    $this->predefinedRubricGenerationSpec = $predefinedRubricGenerationSpec;
  }
  
  public function getPredefinedRubricGenerationSpec()
  {
    return $this->predefinedRubricGenerationSpec;
  }
  
  public function setRubricGenerationSpec(GoogleCloudAiplatformV1EvaluationRunMetricRubricGenerationSpec $rubricGenerationSpec)
  {
    $this->rubricGenerationSpec = $rubricGenerationSpec;
  }
  
  public function getRubricGenerationSpec()
  {
    return $this->rubricGenerationSpec;
  }
  
  public function setRubricGroupKey($rubricGroupKey)
  {
    $this->rubricGroupKey = $rubricGroupKey;
  }
  
  public function getRubricGroupKey()
  {
    return $this->rubricGroupKey;
  }
}


class_alias(GoogleCloudAiplatformV1EvaluationRubricConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRubricConfig');
