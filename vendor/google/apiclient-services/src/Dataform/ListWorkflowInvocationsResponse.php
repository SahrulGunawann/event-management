<?php


namespace Google\Service\Dataform;

class ListWorkflowInvocationsResponse extends \Google\Collection
{
  protected $collection_key = 'workflowInvocations';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $workflowInvocationsType = WorkflowInvocation::class;
  protected $workflowInvocationsDataType = 'array';

  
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
  
  public function setWorkflowInvocations($workflowInvocations)
  {
    $this->workflowInvocations = $workflowInvocations;
  }
  
  public function getWorkflowInvocations()
  {
    return $this->workflowInvocations;
  }
}


class_alias(ListWorkflowInvocationsResponse::class, 'Google_Service_Dataform_ListWorkflowInvocationsResponse');
