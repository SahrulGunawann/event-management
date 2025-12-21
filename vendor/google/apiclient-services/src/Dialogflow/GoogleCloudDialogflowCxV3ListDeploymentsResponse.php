<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'deployments';
  protected $deploymentsType = GoogleCloudDialogflowCxV3Deployment::class;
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


class_alias(GoogleCloudDialogflowCxV3ListDeploymentsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListDeploymentsResponse');
