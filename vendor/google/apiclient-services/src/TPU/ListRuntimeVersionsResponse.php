<?php


namespace Google\Service\TPU;

class ListRuntimeVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $runtimeVersionsType = RuntimeVersion::class;
  protected $runtimeVersionsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRuntimeVersions($runtimeVersions)
  {
    $this->runtimeVersions = $runtimeVersions;
  }
  
  public function getRuntimeVersions()
  {
    return $this->runtimeVersions;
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


class_alias(ListRuntimeVersionsResponse::class, 'Google_Service_TPU_ListRuntimeVersionsResponse');
