<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ContentMap extends \Google\Model
{
  protected $valuesType = GoogleCloudAiplatformV1ContentMapContents::class;
  protected $valuesDataType = 'map';

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudAiplatformV1ContentMap::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ContentMap');
