<?php


namespace Google\Service\CloudDeploy;

class ListDeployPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $deployPoliciesType = DeployPolicy::class;
  protected $deployPoliciesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDeployPolicies($deployPolicies)
  {
    $this->deployPolicies = $deployPolicies;
  }
  
  public function getDeployPolicies()
  {
    return $this->deployPolicies;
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


class_alias(ListDeployPoliciesResponse::class, 'Google_Service_CloudDeploy_ListDeployPoliciesResponse');
