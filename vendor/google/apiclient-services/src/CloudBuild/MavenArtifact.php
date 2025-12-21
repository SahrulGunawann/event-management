<?php


namespace Google\Service\CloudBuild;

class MavenArtifact extends \Google\Model
{
  
  public $artifactId;
  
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


class_alias(MavenArtifact::class, 'Google_Service_CloudBuild_MavenArtifact');
