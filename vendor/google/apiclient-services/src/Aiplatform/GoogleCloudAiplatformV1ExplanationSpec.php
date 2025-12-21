<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplanationSpec extends \Google\Model
{
  protected $metadataType = GoogleCloudAiplatformV1ExplanationMetadata::class;
  protected $metadataDataType = '';
  protected $parametersType = GoogleCloudAiplatformV1ExplanationParameters::class;
  protected $parametersDataType = '';

  
  public function setMetadata(GoogleCloudAiplatformV1ExplanationMetadata $metadata)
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


class_alias(GoogleCloudAiplatformV1ExplanationSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplanationSpec');
