<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ThresholdConfig extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1ThresholdConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ThresholdConfig');
