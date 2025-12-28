<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SyntheticExample extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = GoogleCloudAiplatformV1SyntheticField::class;
  protected $fieldsDataType = 'array';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(GoogleCloudAiplatformV1SyntheticExample::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SyntheticExample');
