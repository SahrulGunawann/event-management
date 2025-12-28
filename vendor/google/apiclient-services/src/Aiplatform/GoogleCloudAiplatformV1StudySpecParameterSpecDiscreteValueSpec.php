<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpecParameterSpecDiscreteValueSpec extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $defaultValue;
  
  public $values;

  public function setDefaultValue($defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  public function setValues($values)
  {
    $this->values = $values;
  }
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudAiplatformV1StudySpecParameterSpecDiscreteValueSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpecParameterSpecDiscreteValueSpec');
