<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecValue extends \Google\Model
{
  
  public $floatValue;
  
  public $stringValue;

  
  public function setFloatValue($floatValue)
  {
    $this->floatValue = $floatValue;
  }
  
  public function getFloatValue()
  {
    return $this->floatValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
}


class_alias(GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecValue::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelEvaluationSliceSliceSliceSpecValue');
