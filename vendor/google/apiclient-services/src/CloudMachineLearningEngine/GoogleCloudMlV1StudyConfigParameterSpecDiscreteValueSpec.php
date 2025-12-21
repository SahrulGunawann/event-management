<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1StudyConfigParameterSpecDiscreteValueSpec extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $values;

  public function setValues($values)
  {
    $this->values = $values;
  }
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudMlV1StudyConfigParameterSpecDiscreteValueSpec::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1StudyConfigParameterSpecDiscreteValueSpec');
