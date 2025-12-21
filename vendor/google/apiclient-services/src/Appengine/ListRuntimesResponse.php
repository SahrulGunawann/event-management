<?php


namespace Google\Service\Appengine;

class ListRuntimesResponse extends \Google\Collection
{
  protected $collection_key = 'runtimes';
  
  public $nextPageToken;
  protected $runtimesType = Runtime::class;
  protected $runtimesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRuntimes($runtimes)
  {
    $this->runtimes = $runtimes;
  }
  
  public function getRuntimes()
  {
    return $this->runtimes;
  }
}


class_alias(ListRuntimesResponse::class, 'Google_Service_Appengine_ListRuntimesResponse');
