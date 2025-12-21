<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantGroundedContent extends \Google\Model
{
  protected $citationMetadataType = GoogleCloudDiscoveryengineV1CitationMetadata::class;
  protected $citationMetadataDataType = '';
  protected $contentType = GoogleCloudDiscoveryengineV1AssistantContent::class;
  protected $contentDataType = '';
  protected $textGroundingMetadataType = GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadata::class;
  protected $textGroundingMetadataDataType = '';

  
  public function setCitationMetadata(GoogleCloudDiscoveryengineV1CitationMetadata $citationMetadata)
  {
    $this->citationMetadata = $citationMetadata;
  }
  
  public function getCitationMetadata()
  {
    return $this->citationMetadata;
  }
  
  public function setContent(GoogleCloudDiscoveryengineV1AssistantContent $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setTextGroundingMetadata(GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadata $textGroundingMetadata)
  {
    $this->textGroundingMetadata = $textGroundingMetadata;
  }
  
  public function getTextGroundingMetadata()
  {
    return $this->textGroundingMetadata;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistantGroundedContent::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantGroundedContent');
