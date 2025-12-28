<?php


namespace Google\Service\ApigeeRegistry;

class ListApiDeploymentRevisionsResponse extends \Google\Collection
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


class_alias(ListApiDeploymentRevisionsResponse::class, 'Google_Service_ApigeeRegistry_ListApiDeploymentRevisionsResponse');
