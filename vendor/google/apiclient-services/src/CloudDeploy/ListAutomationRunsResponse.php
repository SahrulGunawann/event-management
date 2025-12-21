<?php


namespace Google\Service\CloudDeploy;

class ListAutomationRunsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $automationRunsType = AutomationRun::class;
  protected $automationRunsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAutomationRuns($automationRuns)
  {
    $this->automationRuns = $automationRuns;
  }
  
  public function getAutomationRuns()
  {
    return $this->automationRuns;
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


class_alias(ListAutomationRunsResponse::class, 'Google_Service_CloudDeploy_ListAutomationRunsResponse');
