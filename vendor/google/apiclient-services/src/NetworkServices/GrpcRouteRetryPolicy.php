<?php


namespace Google\Service\NetworkServices;

class GrpcRouteRetryPolicy extends \Google\Collection
{
  protected $collection_key = 'retryConditions';
  
  public $numRetries;
  
  public $retryConditions;

  
  public function setNumRetries($numRetries)
  {
    $this->numRetries = $numRetries;
  }
  
  public function getNumRetries()
  {
    return $this->numRetries;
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


class_alias(GrpcRouteRetryPolicy::class, 'Google_Service_NetworkServices_GrpcRouteRetryPolicy');
