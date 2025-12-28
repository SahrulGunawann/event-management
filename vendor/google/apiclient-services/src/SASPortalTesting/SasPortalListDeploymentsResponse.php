<?php


namespace Google\Service\SASPortalTesting;

class SasPortalListDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'deployments';
  protected $deploymentsType = SasPortalDeployment::class;
  protected $deploymentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDeployments($deployments)
  {
    $this->deployments = $deployments;
  }
  
  public function getDeployments()
  {
    return $this->deployments;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(SasPortalListDeploymentsResponse::class, 'Google_Service_SASPortalTesting_SasPortalListDeploymentsResponse');
