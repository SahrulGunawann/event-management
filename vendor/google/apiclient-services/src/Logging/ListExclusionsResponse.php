<?php


namespace Google\Service\Logging;

class ListExclusionsResponse extends \Google\Collection
{
  protected $collection_key = 'exclusions';
  protected $exclusionsType = LogExclusion::class;
  protected $exclusionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setExclusions($exclusions)
  {
    $this->exclusions = $exclusions;
  }
  
  public function getExclusions()
  {
    return $this->exclusions;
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


class_alias(ListExclusionsResponse::class, 'Google_Service_Logging_ListExclusionsResponse');
