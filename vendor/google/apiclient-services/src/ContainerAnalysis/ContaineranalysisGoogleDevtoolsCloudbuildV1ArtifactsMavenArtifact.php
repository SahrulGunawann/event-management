<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1ArtifactsMavenArtifact extends \Google\Model
{
  
  public $artifactId;
  
  public $deployFolder;
  
  public $groupId;
  
  public $path;
  
  public $repository;
  
  public $version;

  
  public function setArtifactId($artifactId)
  {
    $this->artifactId = $artifactId;
  }
  
  public function getArtifactId()
  {
    return $this->artifactId;
  }
  
  public function setDeployFolder($deployFolder)
  {
    $this->deployFolder = $deployFolder;
  }
  
  public function getDeployFolder()
  {
    return $this->deployFolder;
  }
  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setRepository($repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1ArtifactsMavenArtifact::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1ArtifactsMavenArtifact');
