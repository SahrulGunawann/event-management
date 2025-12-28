<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAssistantGroundedContent extends \Google\Model
{
  protected $citationMetadataType = GoogleCloudDiscoveryengineV1alphaCitationMetadata::class;
  protected $citationMetadataDataType = '';
  protected $contentType = GoogleCloudDiscoveryengineV1alphaAssistantContent::class;
  protected $contentDataType = '';
  protected $textGroundingMetadataType = GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadata::class;
  protected $textGroundingMetadataDataType = '';

  
  public function setCitationMetadata(GoogleCloudDiscoveryengineV1alphaCitationMetadata $citationMetadata)
  {
    $this->citationMetadata = $citationMetadata;
  }
  
  public function getCitationMetadata()
  {
    return $this->citationMetadata;
  }
  
  public function setContent(GoogleCloudDiscoveryengineV1alphaAssistantContent $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setTextGroundingMetadata(GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadata $textGroundingMetadata)
  {
    $this->textGroundingMetadata = $textGroundingMetadata;
  }
  
  public function getTextGroundingMetadata()
  {
    return $this->textGroundingMetadata;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAssistantGroundedContent::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAssistantGroundedContent');
