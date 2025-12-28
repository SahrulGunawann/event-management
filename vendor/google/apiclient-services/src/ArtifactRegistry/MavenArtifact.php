<?php


namespace Google\Service\ArtifactRegistry;

class MavenArtifact extends \Google\Model
{
  
  public $artifactId;
  
  public $createTime;
  
  public $groupId;
  
  public $name;
  
  public $pomUri;
  
  public $updateTime;
  
  public $version;

  
  public function setArtifactId($artifactId)
  {
    $this->artifactId = $artifactId;
  }
  
  public function getArtifactId()
  {
    return $this->artifactId;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setGroupId($groupId)
  {
    $this->groupId = $groupId;
  }
  
  public function getGroupId()
  {
    return $this->groupId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPomUri($pomUri)
  {
    $this->pomUri = $pomUri;
  }
  
  public function getPomUri()
  {
    return $this->pomUri;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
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


class_alias(MavenArtifact::class, 'Google_Service_ArtifactRegistry_MavenArtifact');
