<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1PurgeDocumentsRequestInlineSource extends \Google\Collection
{
  protected $collection_key = 'documents';
  
  public $documents;

  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
}


class_alias(GoogleCloudDiscoveryengineV1PurgeDocumentsRequestInlineSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1PurgeDocumentsRequestInlineSource');
