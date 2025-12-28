<?php


namespace Google\Service\Sasportal;

class SasPortalListGcpProjectDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'deployments';
  protected $deploymentsType = SasPortalGcpProjectDeployment::class;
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


class_alias(SasPortalListGcpProjectDeploymentsResponse::class, 'Google_Service_Sasportal_SasPortalListGcpProjectDeploymentsResponse');
