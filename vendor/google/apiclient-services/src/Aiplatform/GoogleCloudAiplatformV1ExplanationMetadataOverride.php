<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplanationMetadataOverride extends \Google\Model
{
  protected $inputsType = GoogleCloudAiplatformV1ExplanationMetadataOverrideInputMetadataOverride::class;
  protected $inputsDataType = 'map';

  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
}


class_alias(GoogleCloudAiplatformV1ExplanationMetadataOverride::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplanationMetadataOverride');
