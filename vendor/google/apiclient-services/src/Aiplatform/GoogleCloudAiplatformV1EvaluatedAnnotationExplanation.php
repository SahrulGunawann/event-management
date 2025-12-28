<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluatedAnnotationExplanation extends \Google\Model
{
  protected $explanationDataType = '';
  
  public $explanationType;

  
  public function setExplanation(GoogleCloudAiplatformV1Explanation $explanation)
  {
    $this->explanation = $explanation;
  }
  
  public function getExplanation()
  {
    return $this->explanation;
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


class_alias(GoogleCloudAiplatformV1EvaluatedAnnotationExplanation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluatedAnnotationExplanation');
