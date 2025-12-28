<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadataReferenceDocumentMetadata extends \Google\Model
{
  
  public $document;
  
  public $domain;
  
  public $mimeType;
  
  public $pageIdentifier;
  
  public $title;
  
  public $uri;

  
  public function setDocument($document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setPageIdentifier($pageIdentifier)
  {
    $this->pageIdentifier = $pageIdentifier;
  }
  
  public function getPageIdentifier()
  {
    return $this->pageIdentifier;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadataReferenceDocumentMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAssistantGroundedContentTextGroundingMetadataReferenceDocumentMetadata');
