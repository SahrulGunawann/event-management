<?php


namespace Google\Service\ContainerAnalysis;

class DeploymentNote extends \Google\Collection
{
  protected $collection_key = 'resourceUri';
  
  public $resourceUri;

  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
}


class_alias(DeploymentNote::class, 'Google_Service_ContainerAnalysis_DeploymentNote');
