<?php


namespace Google\Service\SecurityCommandCenter;

class ListSourcesResponse extends \Google\Collection
{
  protected $collection_key = 'sources';
  
  public $nextPageToken;
  protected $sourcesType = Source::class;
  protected $sourcesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(ListSourcesResponse::class, 'Google_Service_SecurityCommandCenter_ListSourcesResponse');
