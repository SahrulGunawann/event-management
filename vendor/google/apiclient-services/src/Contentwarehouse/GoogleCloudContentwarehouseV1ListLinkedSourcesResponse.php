<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1ListLinkedSourcesResponse extends \Google\Collection
{
  protected $collection_key = 'documentLinks';
  protected $documentLinksType = GoogleCloudContentwarehouseV1DocumentLink::class;
  protected $documentLinksDataType = 'array';
  
  public $nextPageToken;

  
  public function setDocumentLinks($documentLinks)
  {
    $this->documentLinks = $documentLinks;
  }
  
  public function getDocumentLinks()
  {
    return $this->documentLinks;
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


class_alias(GoogleCloudContentwarehouseV1ListLinkedSourcesResponse::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1ListLinkedSourcesResponse');
