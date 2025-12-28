<?php


namespace Google\Service\CloudSearch;

class ListQuerySourcesResponse extends \Google\Collection
{
  protected $collection_key = 'sources';
  
  public $nextPageToken;
  protected $sourcesType = QuerySource::class;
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


class_alias(ListQuerySourcesResponse::class, 'Google_Service_CloudSearch_ListQuerySourcesResponse');
