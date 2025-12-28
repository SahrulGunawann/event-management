<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadFeatureValuesResponseEntityViewData extends \Google\Model
{
  protected $valueType = GoogleCloudAiplatformV1FeatureValue::class;
  protected $valueDataType = '';
  protected $valuesType = GoogleCloudAiplatformV1FeatureValueList::class;
  protected $valuesDataType = '';

  
  public function setValue(GoogleCloudAiplatformV1FeatureValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setValues(GoogleCloudAiplatformV1FeatureValueList $values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudAiplatformV1ReadFeatureValuesResponseEntityViewData::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadFeatureValuesResponseEntityViewData');
