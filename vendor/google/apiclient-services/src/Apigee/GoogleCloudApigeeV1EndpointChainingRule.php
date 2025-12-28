<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1EndpointChainingRule extends \Google\Collection
{
  protected $collection_key = 'proxyIds';
  
  public $deploymentGroup;
  
  public $proxyIds;

  
  public function setDeploymentGroup($deploymentGroup)
  {
    $this->deploymentGroup = $deploymentGroup;
  }
  
  public function getDeploymentGroup()
  {
    return $this->deploymentGroup;
  }
  
  public function setProxyIds($proxyIds)
  {
    $this->proxyIds = $proxyIds;
  }
  
  public function getProxyIds()
  {
    return $this->proxyIds;
  }
}


class_alias(GoogleCloudApigeeV1EndpointChainingRule::class, 'Google_Service_Apigee_GoogleCloudApigeeV1EndpointChainingRule');
