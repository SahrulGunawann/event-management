<?php


namespace Google\Service\CloudDeploy;

class PhaseArtifact extends \Google\Model
{
  
  public $jobManifestsPath;
  
  public $manifestPath;
  
  public $skaffoldConfigPath;

  
  public function setJobManifestsPath($jobManifestsPath)
  {
    $this->jobManifestsPath = $jobManifestsPath;
  }
  
  public function getJobManifestsPath()
  {
    return $this->jobManifestsPath;
  }
  
  public function setManifestPath($manifestPath)
  {
    $this->manifestPath = $manifestPath;
  }
  
  public function getManifestPath()
  {
    return $this->manifestPath;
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


class_alias(PhaseArtifact::class, 'Google_Service_CloudDeploy_PhaseArtifact');
