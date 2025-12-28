<?php


namespace Google\Service\DeveloperConnect;

class GoogleArtifactRegistry extends \Google\Model
{
  
  public $artifactRegistryPackage;
  
  public $projectId;

  
  public function setArtifactRegistryPackage($artifactRegistryPackage)
  {
    $this->artifactRegistryPackage = $artifactRegistryPackage;
  }
  
  public function getArtifactRegistryPackage()
  {
    return $this->artifactRegistryPackage;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(GoogleArtifactRegistry::class, 'Google_Service_DeveloperConnect_GoogleArtifactRegistry');
