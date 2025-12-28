<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpecIntValueCondition extends \Google\Collection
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


class_alias(GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpecIntValueCondition::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpecParameterSpecConditionalParameterSpecIntValueCondition');
