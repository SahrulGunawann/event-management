<?php


namespace Google\Service\ManagedKafka;

class ListTopicsResponse extends \Google\Collection
{
  protected $collection_key = 'topics';
  
  public $nextPageToken;
  protected $topicsType = Topic::class;
  protected $topicsDataType = 'array';

  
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


class_alias(ListTopicsResponse::class, 'Google_Service_ManagedKafka_ListTopicsResponse');
