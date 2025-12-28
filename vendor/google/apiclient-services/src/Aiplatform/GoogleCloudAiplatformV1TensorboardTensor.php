<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TensorboardTensor extends \Google\Model
{
  
  public $value;
  
  public $versionNumber;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setVersionNumber($versionNumber)
  {
    $this->versionNumber = $versionNumber;
  }
  
  public function getVersionNumber()
  {
    return $this->versionNumber;
  }
}


class_alias(GoogleCloudAiplatformV1TensorboardTensor::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TensorboardTensor');
