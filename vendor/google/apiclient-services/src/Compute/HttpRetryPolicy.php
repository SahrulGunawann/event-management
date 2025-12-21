<?php


namespace Google\Service\Compute;

class HttpRetryPolicy extends \Google\Collection
{
  protected $collection_key = 'retryConditions';
  
  public $numRetries;
  protected $perTryTimeoutType = Duration::class;
  protected $perTryTimeoutDataType = '';
  
  public $retryConditions;

  
  public function setNumRetries($numRetries)
  {
    $this->numRetries = $numRetries;
  }
  
  public function getNumRetries()
  {
    return $this->numRetries;
  }
  
  public function setPerTryTimeout(Duration $perTryTimeout)
  {
    $this->perTryTimeout = $perTryTimeout;
  }
  
  public function getPerTryTimeout()
  {
    return $this->perTryTimeout;
  }
  
  public function setRetryConditions($retryConditions)
  {
    $this->retryConditions = $retryConditions;
  }
  
  public function getRetryConditions()
  {
    return $this->retryConditions;
  }
}


class_alias(HttpRetryPolicy::class, 'Google_Service_Compute_HttpRetryPolicy');
