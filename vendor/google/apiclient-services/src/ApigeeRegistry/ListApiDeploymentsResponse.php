<?php


namespace Google\Service\ApigeeRegistry;

class ListApiDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'apiDeployments';
  protected $apiDeploymentsType = ApiDeployment::class;
  protected $apiDeploymentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setApiDeployments($apiDeployments)
  {
    $this->apiDeployments = $apiDeployments;
  }
  
  public function getApiDeployments()
  {
    return $this->apiDeployments;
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


class_alias(ListApiDeploymentsResponse::class, 'Google_Service_ApigeeRegistry_ListApiDeploymentsResponse');
