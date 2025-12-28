<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagFileTransformationConfig extends \Google\Model
{
  protected $ragFileChunkingConfigType = GoogleCloudAiplatformV1RagFileChunkingConfig::class;
  protected $ragFileChunkingConfigDataType = '';

  
  public function setRagFileChunkingConfig(GoogleCloudAiplatformV1RagFileChunkingConfig $ragFileChunkingConfig)
  {
    $this->ragFileChunkingConfig = $ragFileChunkingConfig;
  }
  
  public function getRagFileChunkingConfig()
  {
    return $this->ragFileChunkingConfig;
  }
}


class_alias(GoogleCloudAiplatformV1RagFileTransformationConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagFileTransformationConfig');
