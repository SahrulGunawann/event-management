<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ChunkAnnotationMetadata extends \Google\Model
{
  
  public $imageId;
  protected $structuredContentType = GoogleCloudDiscoveryengineV1ChunkStructuredContent::class;
  protected $structuredContentDataType = '';

  
  public function setImageId($imageId)
  {
    $this->imageId = $imageId;
  }
  
  public function getImageId()
  {
    return $this->imageId;
  }
  
  public function setStructuredContent(GoogleCloudDiscoveryengineV1ChunkStructuredContent $structuredContent)
  {
    $this->structuredContent = $structuredContent;
  }
  
  public function getStructuredContent()
  {
    return $this->structuredContent;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ChunkAnnotationMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ChunkAnnotationMetadata');
