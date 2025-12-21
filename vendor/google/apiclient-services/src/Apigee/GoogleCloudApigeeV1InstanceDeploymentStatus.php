<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1InstanceDeploymentStatus extends \Google\Collection
{
  protected $collection_key = 'deployedRoutes';
  protected $deployedRevisionsType = GoogleCloudApigeeV1InstanceDeploymentStatusDeployedRevision::class;
  protected $deployedRevisionsDataType = 'array';
  protected $deployedRoutesType = GoogleCloudApigeeV1InstanceDeploymentStatusDeployedRoute::class;
  protected $deployedRoutesDataType = 'array';
  
  public $instance;

  
  public function setDeployedRevisions($deployedRevisions)
  {
    $this->deployedRevisions = $deployedRevisions;
  }
  
  public function getDeployedRevisions()
  {
    return $this->deployedRevisions;
  }
  
  public function setDeployedRoutes($deployedRoutes)
  {
    $this->deployedRoutes = $deployedRoutes;
  }
  
  public function getDeployedRoutes()
  {
    return $this->deployedRoutes;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
}


class_alias(GoogleCloudApigeeV1InstanceDeploymentStatus::class, 'Google_Service_Apigee_GoogleCloudApigeeV1InstanceDeploymentStatus');
