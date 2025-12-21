<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaListDocumentsResponse extends \Google\Collection
{
  protected $collection_key = 'documents';
  protected $documentsType = GoogleCloudDiscoveryengineV1betaDocument::class;
  protected $documentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaListDocumentsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaListDocumentsResponse');
