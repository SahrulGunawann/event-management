<?php


namespace Google\Service\NetworkSecurity;

class ListInterceptDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $interceptDeploymentsType = InterceptDeployment::class;
  protected $interceptDeploymentsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setInterceptDeployments($interceptDeployments)
  {
    $this->interceptDeployments = $interceptDeployments;
  }
  
  public function getInterceptDeployments()
  {
    return $this->interceptDeployments;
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


class_alias(ListInterceptDeploymentsResponse::class, 'Google_Service_NetworkSecurity_ListInterceptDeploymentsResponse');
