<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Scalar extends \Google\Model
{
  
  public $value;

  public function setValue($value)
  {
    $this->value = $value;
  }
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudAiplatformV1Scalar::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Scalar');
