<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureValueList extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $valuesType = GoogleCloudAiplatformV1FeatureValue::class;
  protected $valuesDataType = 'array';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureValueList::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureValueList');
