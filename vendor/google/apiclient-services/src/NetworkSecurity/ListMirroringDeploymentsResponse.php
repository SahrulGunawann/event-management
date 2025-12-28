<?php


namespace Google\Service\NetworkSecurity;

class ListMirroringDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $mirroringDeploymentsType = MirroringDeployment::class;
  protected $mirroringDeploymentsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMirroringDeployments($mirroringDeployments)
  {
    $this->mirroringDeployments = $mirroringDeployments;
  }
  
  public function getMirroringDeployments()
  {
    return $this->mirroringDeployments;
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


class_alias(ListMirroringDeploymentsResponse::class, 'Google_Service_NetworkSecurity_ListMirroringDeploymentsResponse');
