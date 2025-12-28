<?php


namespace Google\Service\CloudAsset;

class QueryAssetsRequest extends \Google\Model
{
  
  public $jobReference;
  protected $outputConfigType = QueryAssetsOutputConfig::class;
  protected $outputConfigDataType = '';
  
  public $pageSize;
  
  public $pageToken;
  
  public $readTime;
  protected $readTimeWindowType = TimeWindow::class;
  protected $readTimeWindowDataType = '';
  
  public $statement;
  
  public $timeout;

  
  public function setJobReference($jobReference)
  {
    $this->jobReference = $jobReference;
  }
  
  public function getJobReference()
  {
    return $this->jobReference;
  }
  
  public function setOutputConfig(QueryAssetsOutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
  
  public function setReadTimeWindow(TimeWindow $readTimeWindow)
  {
    $this->readTimeWindow = $readTimeWindow;
  }
  
  public function getReadTimeWindow()
  {
    return $this->readTimeWindow;
  }
  
  public function setStatement($statement)
  {
    $this->statement = $statement;
  }
  
  public function getStatement()
  {
    return $this->statement;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(QueryAssetsRequest::class, 'Google_Service_CloudAsset_QueryAssetsRequest');
