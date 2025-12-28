<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EmbedContentResponse extends \Google\Model
{
  protected $embeddingType = GoogleCloudAiplatformV1EmbedContentResponseEmbedding::class;
  protected $embeddingDataType = '';
  
  public $truncated;
  protected $usageMetadataType = GoogleCloudAiplatformV1UsageMetadata::class;
  protected $usageMetadataDataType = '';

  
  public function setEmbedding(GoogleCloudAiplatformV1EmbedContentResponseEmbedding $embedding)
  {
    $this->embedding = $embedding;
  }
  
  public function getEmbedding()
  {
    return $this->embedding;
  }
  
  public function setTruncated($truncated)
  {
    $this->truncated = $truncated;
  }
  
  public function getTruncated()
  {
    return $this->truncated;
  }
  
  public function setUsageMetadata(GoogleCloudAiplatformV1UsageMetadata $usageMetadata)
  {
    $this->usageMetadata = $usageMetadata;
  }
  
  public function getUsageMetadata()
  {
    return $this->usageMetadata;
  }
}


class_alias(GoogleCloudAiplatformV1EmbedContentResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EmbedContentResponse');
