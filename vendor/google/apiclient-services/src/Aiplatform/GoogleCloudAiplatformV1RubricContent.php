<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RubricContent extends \Google\Model
{
  protected $propertyType = GoogleCloudAiplatformV1RubricContentProperty::class;
  protected $propertyDataType = '';

  
  public function setProperty(GoogleCloudAiplatformV1RubricContentProperty $property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
}


class_alias(GoogleCloudAiplatformV1RubricContent::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RubricContent');
