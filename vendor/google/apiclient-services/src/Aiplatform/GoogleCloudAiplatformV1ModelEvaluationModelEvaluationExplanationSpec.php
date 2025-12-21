<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelEvaluationModelEvaluationExplanationSpec extends \Google\Model
{
  protected $explanationSpecType = GoogleCloudAiplatformV1ExplanationSpec::class;
  protected $explanationSpecDataType = '';
  
  public $explanationType;

  
  public function setExplanationSpec(GoogleCloudAiplatformV1ExplanationSpec $explanationSpec)
  {
    $this->explanationSpec = $explanationSpec;
  }
  
  public function getExplanationSpec()
  {
    return $this->explanationSpec;
  }
  
  public function setExplanationType($explanationType)
  {
    $this->explanationType = $explanationType;
  }
  
  public function getExplanationType()
  {
    return $this->explanationType;
  }
}


class_alias(GoogleCloudAiplatformV1ModelEvaluationModelEvaluationExplanationSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelEvaluationModelEvaluationExplanationSpec');
