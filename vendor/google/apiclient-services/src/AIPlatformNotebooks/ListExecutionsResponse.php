<?php


namespace Google\Service\AIPlatformNotebooks;

class ListExecutionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $executionsType = Execution::class;
  protected $executionsDataType = 'array';
  public $executions = [];
  
  public $nextPageToken;
  
  public $unreachable = [];

  
  public function setExecutions($executions)
  {
    $this->executions = $executions;
  }
  
  public function getExecutions()
  {
    return $this->executions;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListExecutionsResponse::class, 'Google_Service_AIPlatformNotebooks_ListExecutionsResponse');
