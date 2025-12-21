<?php


namespace Google\Service\PubsubLite;

class ListReservationTopicsResponse extends \Google\Collection
{
  protected $collection_key = 'topics';
  
  public $nextPageToken;
  
  public $topics;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTopics($topics)
  {
    $this->topics = $topics;
  }
  
  public function getTopics()
  {
    return $this->topics;
  }
}


class_alias(ListReservationTopicsResponse::class, 'Google_Service_PubsubLite_ListReservationTopicsResponse');
