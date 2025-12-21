<?php


namespace Google\Service\Testing;

class ResultStorage extends \Google\Model
{
  protected $googleCloudStorageType = GoogleCloudStorage::class;
  protected $googleCloudStorageDataType = '';
  
  public $resultsUrl;
  protected $toolResultsExecutionType = ToolResultsExecution::class;
  protected $toolResultsExecutionDataType = '';
  protected $toolResultsHistoryType = ToolResultsHistory::class;
  protected $toolResultsHistoryDataType = '';

  
  public function setGoogleCloudStorage(GoogleCloudStorage $googleCloudStorage)
  {
    $this->googleCloudStorage = $googleCloudStorage;
  }
  
  public function getGoogleCloudStorage()
  {
    return $this->googleCloudStorage;
  }
  
  public function setResultsUrl($resultsUrl)
  {
    $this->resultsUrl = $resultsUrl;
  }
  
  public function getResultsUrl()
  {
    return $this->resultsUrl;
  }
  
  public function setToolResultsExecution(ToolResultsExecution $toolResultsExecution)
  {
    $this->toolResultsExecution = $toolResultsExecution;
  }
  
  public function getToolResultsExecution()
  {
    return $this->toolResultsExecution;
  }
  
  public function setToolResultsHistory(ToolResultsHistory $toolResultsHistory)
  {
    $this->toolResultsHistory = $toolResultsHistory;
  }
  
  public function getToolResultsHistory()
  {
    return $this->toolResultsHistory;
  }
}


class_alias(ResultStorage::class, 'Google_Service_Testing_ResultStorage');
