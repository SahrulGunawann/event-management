<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadataReference extends \Google\Model
{
  
  public $content;
  protected $documentMetadataType = GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadataReferenceDocumentMetadata::class;
  protected $documentMetadataDataType = '';

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setDocumentMetadata(GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadataReferenceDocumentMetadata $documentMetadata)
  {
    $this->documentMetadata = $documentMetadata;
  }
  
  public function getDocumentMetadata()
  {
    return $this->documentMetadata;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadataReference::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantGroundedContentTextGroundingMetadataReference');
