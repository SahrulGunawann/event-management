<?php


namespace Google\Service\WorkflowExecutions;

class ListExecutionsResponse extends \Google\Collection
{
  protected $collection_key = 'executions';
  protected $executionsType = Execution::class;
  protected $executionsDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(ListExecutionsResponse::class, 'Google_Service_WorkflowExecutions_ListExecutionsResponse');
