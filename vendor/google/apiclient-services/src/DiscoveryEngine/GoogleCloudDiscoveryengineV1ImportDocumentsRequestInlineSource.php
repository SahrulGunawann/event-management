<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ImportDocumentsRequestInlineSource extends \Google\Collection
{
  protected $collection_key = 'documents';
  protected $documentsType = GoogleCloudDiscoveryengineV1Document::class;
  protected $documentsDataType = 'array';

  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ImportDocumentsRequestInlineSource::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ImportDocumentsRequestInlineSource');
