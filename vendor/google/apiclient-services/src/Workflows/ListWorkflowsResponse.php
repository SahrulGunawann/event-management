<?php


namespace Google\Service\Workflows;

class ListWorkflowsResponse extends \Google\Collection
{
  protected $collection_key = 'workflows';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $workflowsType = Workflow::class;
  protected $workflowsDataType = 'array';

  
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
  
  public function setWorkflows($workflows)
  {
    $this->workflows = $workflows;
  }
  
  public function getWorkflows()
  {
    return $this->workflows;
  }
}


class_alias(ListWorkflowsResponse::class, 'Google_Service_Workflows_ListWorkflowsResponse');
