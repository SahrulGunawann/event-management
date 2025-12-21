<?php


namespace Google\Service\Bigquery;

class RemoteFunctionOptions extends \Google\Model
{
  
  public $connection;
  
  public $endpoint;
  
  public $maxBatchingRows;
  
  public $userDefinedContext;

  
  public function setConnection($connection)
  {
    $this->connection = $connection;
  }
  
  public function getConnection()
  {
    return $this->connection;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setMaxBatchingRows($maxBatchingRows)
  {
    $this->maxBatchingRows = $maxBatchingRows;
  }
  
  public function getMaxBatchingRows()
  {
    return $this->maxBatchingRows;
  }
  
  public function setUserDefinedContext($userDefinedContext)
  {
    $this->userDefinedContext = $userDefinedContext;
  }
  
  public function getUserDefinedContext()
  {
    return $this->userDefinedContext;
  }
}


class_alias(RemoteFunctionOptions::class, 'Google_Service_Bigquery_RemoteFunctionOptions');
