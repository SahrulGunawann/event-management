<?php


namespace Google\Service\SecurityPosture;

class ListPostureDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $postureDeploymentsType = PostureDeployment::class;
  protected $postureDeploymentsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPostureDeployments($postureDeployments)
  {
    $this->postureDeployments = $postureDeployments;
  }
  
  public function getPostureDeployments()
  {
    return $this->postureDeployments;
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


class_alias(ListPostureDeploymentsResponse::class, 'Google_Service_SecurityPosture_ListPostureDeploymentsResponse');
