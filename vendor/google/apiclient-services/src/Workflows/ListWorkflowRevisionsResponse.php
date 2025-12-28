<?php


namespace Google\Service\Workflows;

class ListWorkflowRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'workflows';
  
  public $nextPageToken;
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
  
  public function setWorkflows($workflows)
  {
    $this->workflows = $workflows;
  }
  
  public function getWorkflows()
  {
    return $this->workflows;
  }
}


class_alias(ListWorkflowRevisionsResponse::class, 'Google_Service_Workflows_ListWorkflowRevisionsResponse');
