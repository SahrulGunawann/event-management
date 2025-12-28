<?php


namespace Google\Service\Logging;

class ListLinksResponse extends \Google\Collection
{
  protected $collection_key = 'links';
  protected $linksType = Link::class;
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


class_alias(ListLinksResponse::class, 'Google_Service_Logging_ListLinksResponse');
