<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpecParameterSpecDoubleValueSpec extends \Google\Model
{
  
  public $defaultValue;
  
  public $maxValue;
  
  public $minValue;

  public function setDefaultValue($defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  public function getMinValue()
  {
    return $this->minValue;
  }
}


class_alias(GoogleCloudAiplatformV1StudySpecParameterSpecDoubleValueSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpecParameterSpecDoubleValueSpec');
