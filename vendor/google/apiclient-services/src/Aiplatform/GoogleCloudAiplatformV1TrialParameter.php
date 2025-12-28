<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrialParameter extends \Google\Model
{
  
  public $parameterId;
  
  public $value;

  
  public function setParameterId($parameterId)
  {
    $this->parameterId = $parameterId;
  }
  
  public function getParameterId()
  {
    return $this->parameterId;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudAiplatformV1TrialParameter::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrialParameter');
