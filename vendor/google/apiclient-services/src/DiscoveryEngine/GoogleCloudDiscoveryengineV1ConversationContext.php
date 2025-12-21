<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ConversationContext extends \Google\Collection
{
  protected $collection_key = 'contextDocuments';
  
  public $activeDocument;
  
  public $contextDocuments;

  
  public function setActiveDocument($activeDocument)
  {
    $this->activeDocument = $activeDocument;
  }
  
  public function getActiveDocument()
  {
    return $this->activeDocument;
  }
  
  public function setContextDocuments($contextDocuments)
  {
    $this->contextDocuments = $contextDocuments;
  }
  
  public function getContextDocuments()
  {
    return $this->contextDocuments;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ConversationContext::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ConversationContext');
