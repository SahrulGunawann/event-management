<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagFileChunkingConfigFixedLengthChunking extends \Google\Model
{
  
  public $chunkOverlap;
  
  public $chunkSize;

  
  public function setChunkOverlap($chunkOverlap)
  {
    $this->chunkOverlap = $chunkOverlap;
  }
  
  public function getChunkOverlap()
  {
    return $this->chunkOverlap;
  }
  
  public function setChunkSize($chunkSize)
  {
    $this->chunkSize = $chunkSize;
  }
  
  public function getChunkSize()
  {
    return $this->chunkSize;
  }
}


class_alias(GoogleCloudAiplatformV1RagFileChunkingConfigFixedLengthChunking::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagFileChunkingConfigFixedLengthChunking');
