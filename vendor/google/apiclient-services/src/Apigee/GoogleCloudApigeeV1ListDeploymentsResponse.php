<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'deployments';
  protected $deploymentsType = GoogleCloudApigeeV1Deployment::class;
  protected $deploymentsDataType = 'array';

  
  public function setDeployments($deployments)
  {
    $this->deployments = $deployments;
  }
  
  public function getDeployments()
  {
    return $this->deployments;
  }
}


class_alias(GoogleCloudApigeeV1ListDeploymentsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListDeploymentsResponse');
