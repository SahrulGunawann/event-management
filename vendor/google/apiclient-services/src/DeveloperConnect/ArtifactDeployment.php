<?php


namespace Google\Service\DeveloperConnect;

class ArtifactDeployment extends \Google\Collection
{
  protected $collection_key = 'sourceCommitUris';
  
  public $artifactAlias;
  
  public $artifactReference;
  
  public $containerStatusSummary;
  
  public $deployTime;
  
  public $id;
  
  public $sourceCommitUris;
  
  public $undeployTime;

  
  public function setArtifactAlias($artifactAlias)
  {
    $this->artifactAlias = $artifactAlias;
  }
  
  public function getArtifactAlias()
  {
    return $this->artifactAlias;
  }
  
  public function setArtifactReference($artifactReference)
  {
    $this->artifactReference = $artifactReference;
  }
  
  public function getArtifactReference()
  {
    return $this->artifactReference;
  }
  
  public function setContainerStatusSummary($containerStatusSummary)
  {
    $this->containerStatusSummary = $containerStatusSummary;
  }
  
  public function getContainerStatusSummary()
  {
    return $this->containerStatusSummary;
  }
  
  public function setDeployTime($deployTime)
  {
    $this->deployTime = $deployTime;
  }
  
  public function getDeployTime()
  {
    return $this->deployTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setSourceCommitUris($sourceCommitUris)
  {
    $this->sourceCommitUris = $sourceCommitUris;
  }
  
  public function getSourceCommitUris()
  {
    return $this->sourceCommitUris;
  }
  
  public function setUndeployTime($undeployTime)
  {
    $this->undeployTime = $undeployTime;
  }
  
  public function getUndeployTime()
  {
    return $this->undeployTime;
  }
}


class_alias(ArtifactDeployment::class, 'Google_Service_DeveloperConnect_ArtifactDeployment');
