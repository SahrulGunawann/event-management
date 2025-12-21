<?php


namespace Google\Service\CloudDeploy;

class TargetArtifact extends \Google\Model
{
  
  public $artifactUri;
  
  public $manifestPath;
  protected $phaseArtifactsType = PhaseArtifact::class;
  protected $phaseArtifactsDataType = 'map';
  
  public $skaffoldConfigPath;

  
  public function setArtifactUri($artifactUri)
  {
    $this->artifactUri = $artifactUri;
  }
  
  public function getArtifactUri()
  {
    return $this->artifactUri;
  }
  
  public function setManifestPath($manifestPath)
  {
    $this->manifestPath = $manifestPath;
  }
  
  public function getManifestPath()
  {
    return $this->manifestPath;
  }
  
  public function setPhaseArtifacts($phaseArtifacts)
  {
    $this->phaseArtifacts = $phaseArtifacts;
  }
  
  public function getPhaseArtifacts()
  {
    return $this->phaseArtifacts;
  }
  
  public function setSkaffoldConfigPath($skaffoldConfigPath)
  {
    $this->skaffoldConfigPath = $skaffoldConfigPath;
  }
  
  public function getSkaffoldConfigPath()
  {
    return $this->skaffoldConfigPath;
  }
}


class_alias(TargetArtifact::class, 'Google_Service_CloudDeploy_TargetArtifact');
