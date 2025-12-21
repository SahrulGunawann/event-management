<?php


namespace Google\Service\CloudAsset;

class QueryAssetsResponse extends \Google\Model
{
  
  public $done;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $jobReference;
  protected $outputConfigType = QueryAssetsOutputConfig::class;
  protected $outputConfigDataType = '';
  protected $queryResultType = QueryResult::class;
  protected $queryResultDataType = '';

  
  public function setDone($done)
  {
    $this->done = $done;
  }
  
  public function getDone()
  {
    return $this->done;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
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
  
  public function setQueryResult(QueryResult $queryResult)
  {
    $this->queryResult = $queryResult;
  }
  
  public function getQueryResult()
  {
    return $this->queryResult;
  }
}


class_alias(QueryAssetsResponse::class, 'Google_Service_CloudAsset_QueryAssetsResponse');
