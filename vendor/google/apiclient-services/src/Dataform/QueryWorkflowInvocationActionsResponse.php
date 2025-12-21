<?php


namespace Google\Service\Dataform;

class QueryWorkflowInvocationActionsResponse extends \Google\Collection
{
  protected $collection_key = 'workflowInvocationActions';
  
  public $nextPageToken;
  protected $workflowInvocationActionsType = WorkflowInvocationAction::class;
  protected $workflowInvocationActionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWorkflowInvocationActions($workflowInvocationActions)
  {
    $this->workflowInvocationActions = $workflowInvocationActions;
  }
  
  public function getWorkflowInvocationActions()
  {
    return $this->workflowInvocationActions;
  }
}


class_alias(QueryWorkflowInvocationActionsResponse::class, 'Google_Service_Dataform_QueryWorkflowInvocationActionsResponse');
