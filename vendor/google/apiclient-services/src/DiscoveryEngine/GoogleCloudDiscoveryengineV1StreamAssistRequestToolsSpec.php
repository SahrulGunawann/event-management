<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpec extends \Google\Model
{
  protected $imageGenerationSpecType = GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpecImageGenerationSpec::class;
  protected $imageGenerationSpecDataType = '';
  protected $vertexAiSearchSpecType = GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpecVertexAiSearchSpec::class;
  protected $vertexAiSearchSpecDataType = '';
  protected $videoGenerationSpecType = GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpecVideoGenerationSpec::class;
  protected $videoGenerationSpecDataType = '';
  protected $webGroundingSpecType = GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpecWebGroundingSpec::class;
  protected $webGroundingSpecDataType = '';

  
  public function setImageGenerationSpec(GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpecImageGenerationSpec $imageGenerationSpec)
  {
    $this->imageGenerationSpec = $imageGenerationSpec;
  }
  
  public function getImageGenerationSpec()
  {
    return $this->imageGenerationSpec;
  }
  
  public function setVertexAiSearchSpec(GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpecVertexAiSearchSpec $vertexAiSearchSpec)
  {
    $this->vertexAiSearchSpec = $vertexAiSearchSpec;
  }
  
  public function getVertexAiSearchSpec()
  {
    return $this->vertexAiSearchSpec;
  }
  
  public function setVideoGenerationSpec(GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpecVideoGenerationSpec $videoGenerationSpec)
  {
    $this->videoGenerationSpec = $videoGenerationSpec;
  }
  
  public function getVideoGenerationSpec()
  {
    return $this->videoGenerationSpec;
  }
  
  public function setWebGroundingSpec(GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpecWebGroundingSpec $webGroundingSpec)
  {
    $this->webGroundingSpec = $webGroundingSpec;
  }
  
  public function getWebGroundingSpec()
  {
    return $this->webGroundingSpec;
  }
}


class_alias(GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpec');
