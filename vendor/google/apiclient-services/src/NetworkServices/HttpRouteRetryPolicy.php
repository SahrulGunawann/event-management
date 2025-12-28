<?php


namespace Google\Service\NetworkServices;

class HttpRouteRetryPolicy extends \Google\Collection
{
  protected $collection_key = 'retryConditions';
  
  public $numRetries;
  
  public $perTryTimeout;
  
  public $retryConditions;

  
  public function setNumRetries($numRetries)
  {
    $this->numRetries = $numRetries;
  }
  
  public function getNumRetries()
  {
    return $this->numRetries;
  }
  
  public function setPerTryTimeout($perTryTimeout)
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


class_alias(HttpRouteRetryPolicy::class, 'Google_Service_NetworkServices_HttpRouteRetryPolicy');
