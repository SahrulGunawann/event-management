<?php


namespace Google\Service\CloudFilestore;

class PscConfig extends \Google\Model
{
  
  public $endpointProject;

  
  public function setEndpointProject($endpointProject)
  {
    $this->endpointProject = $endpointProject;
  }
  
  public function getEndpointProject()
  {
    return $this->endpointProject;
  }
}


class_alias(PscConfig::class, 'Google_Service_CloudFilestore_PscConfig');
