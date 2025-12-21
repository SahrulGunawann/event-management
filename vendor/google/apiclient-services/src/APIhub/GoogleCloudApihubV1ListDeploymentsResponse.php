<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'deployments';
  protected $deploymentsType = GoogleCloudApihubV1Deployment::class;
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


class_alias(GoogleCloudApihubV1ListDeploymentsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListDeploymentsResponse');
