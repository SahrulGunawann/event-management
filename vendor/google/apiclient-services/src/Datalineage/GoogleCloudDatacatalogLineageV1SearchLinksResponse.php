<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1SearchLinksResponse extends \Google\Collection
{
  protected $collection_key = 'links';
  protected $linksType = GoogleCloudDatacatalogLineageV1Link::class;
  protected $linksDataType = 'array';
  
  public $nextPageToken;

  
  public function setLinks($links)
  {
    $this->links = $links;
  }
  
  public function getLinks()
  {
    return $this->links;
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


class_alias(GoogleCloudDatacatalogLineageV1SearchLinksResponse::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1SearchLinksResponse');
