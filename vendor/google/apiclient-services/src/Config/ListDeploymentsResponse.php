<?php


namespace Google\Service\Config;

class ListDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $deploymentsType = Deployment::class;
  protected $deploymentsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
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
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListDeploymentsResponse::class, 'Google_Service_Config_ListDeploymentsResponse');
