<?php


namespace Google\Service\Testing;

class ToolResultsHistory extends \Google\Model
{
  
  public $historyId;
  
  public $projectId;

  
  public function setHistoryId($historyId)
  {
    $this->historyId = $historyId;
  }
  
  public function getHistoryId()
  {
    return $this->historyId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(ToolResultsHistory::class, 'Google_Service_Testing_ToolResultsHistory');
