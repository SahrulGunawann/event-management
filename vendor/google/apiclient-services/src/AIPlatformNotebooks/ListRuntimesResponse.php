<?php


namespace Google\Service\AIPlatformNotebooks;

class ListRuntimesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $runtimesType = Runtime::class;
  protected $runtimesDataType = 'array';
  public $runtimes = [];
  
  public $unreachable = [];

  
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
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListRuntimesResponse::class, 'Google_Service_AIPlatformNotebooks_ListRuntimesResponse');
