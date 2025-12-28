<?php


namespace Google\Service\Dataform;

class ListWorkflowConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'workflowConfigs';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $workflowConfigsType = WorkflowConfig::class;
  protected $workflowConfigsDataType = 'array';

  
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
  
  public function setWorkflowConfigs($workflowConfigs)
  {
    $this->workflowConfigs = $workflowConfigs;
  }
  
  public function getWorkflowConfigs()
  {
    return $this->workflowConfigs;
  }
}


class_alias(ListWorkflowConfigsResponse::class, 'Google_Service_Dataform_ListWorkflowConfigsResponse');
