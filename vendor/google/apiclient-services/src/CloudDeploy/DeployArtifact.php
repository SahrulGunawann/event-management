<?php


namespace Google\Service\CloudDeploy;

class DeployArtifact extends \Google\Collection
{
  protected $collection_key = 'manifestPaths';
  
  public $artifactUri;
  
  public $manifestPaths;

  
  public function setArtifactUri($artifactUri)
  {
    $this->artifactUri = $artifactUri;
  }
  
  public function getArtifactUri()
  {
    return $this->artifactUri;
  }
  
  public function setManifestPaths($manifestPaths)
  {
    $this->manifestPaths = $manifestPaths;
  }
  
  public function getManifestPaths()
  {
    return $this->manifestPaths;
  }
}


class_alias(DeployArtifact::class, 'Google_Service_CloudDeploy_DeployArtifact');
