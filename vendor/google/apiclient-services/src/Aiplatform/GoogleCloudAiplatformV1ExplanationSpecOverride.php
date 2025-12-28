<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplanationSpecOverride extends \Google\Model
{
  protected $examplesOverrideType = GoogleCloudAiplatformV1ExamplesOverride::class;
  protected $examplesOverrideDataType = '';
  protected $metadataType = GoogleCloudAiplatformV1ExplanationMetadataOverride::class;
  protected $metadataDataType = '';
  protected $parametersType = GoogleCloudAiplatformV1ExplanationParameters::class;
  protected $parametersDataType = '';

  
  public function setExamplesOverride(GoogleCloudAiplatformV1ExamplesOverride $examplesOverride)
  {
    $this->examplesOverride = $examplesOverride;
  }
  
  public function getExamplesOverride()
  {
    return $this->examplesOverride;
  }
  
  public function setMetadata(GoogleCloudAiplatformV1ExplanationMetadataOverride $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setParameters(GoogleCloudAiplatformV1ExplanationParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GoogleCloudAiplatformV1ExplanationSpecOverride::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplanationSpecOverride');
