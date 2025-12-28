<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagFileChunkingConfig extends \Google\Model
{
  protected $fixedLengthChunkingType = GoogleCloudAiplatformV1RagFileChunkingConfigFixedLengthChunking::class;
  protected $fixedLengthChunkingDataType = '';

  
  public function setFixedLengthChunking(GoogleCloudAiplatformV1RagFileChunkingConfigFixedLengthChunking $fixedLengthChunking)
  {
    $this->fixedLengthChunking = $fixedLengthChunking;
  }
  
  public function getFixedLengthChunking()
  {
    return $this->fixedLengthChunking;
  }
}


class_alias(GoogleCloudAiplatformV1RagFileChunkingConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagFileChunkingConfig');
