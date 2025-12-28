<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1BatchSearchLinkProcessesResponse extends \Google\Collection
{
  protected $collection_key = 'processLinks';
  
  public $nextPageToken;
  protected $processLinksType = GoogleCloudDatacatalogLineageV1ProcessLinks::class;
  protected $processLinksDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProcessLinks($processLinks)
  {
    $this->processLinks = $processLinks;
  }
  
  public function getProcessLinks()
  {
    return $this->processLinks;
  }
}


class_alias(GoogleCloudDatacatalogLineageV1BatchSearchLinkProcessesResponse::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1BatchSearchLinkProcessesResponse');
