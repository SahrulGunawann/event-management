<?php


namespace Google\Service\DeveloperConnect;

class ArtifactConfig extends \Google\Model
{
  protected $googleArtifactAnalysisType = GoogleArtifactAnalysis::class;
  protected $googleArtifactAnalysisDataType = '';
  protected $googleArtifactRegistryType = GoogleArtifactRegistry::class;
  protected $googleArtifactRegistryDataType = '';
  
  public $uri;

  
  public function setGoogleArtifactAnalysis(GoogleArtifactAnalysis $googleArtifactAnalysis)
  {
    $this->googleArtifactAnalysis = $googleArtifactAnalysis;
  }
  
  public function getGoogleArtifactAnalysis()
  {
    return $this->googleArtifactAnalysis;
  }
  
  public function setGoogleArtifactRegistry(GoogleArtifactRegistry $googleArtifactRegistry)
  {
    $this->googleArtifactRegistry = $googleArtifactRegistry;
  }
  
  public function getGoogleArtifactRegistry()
  {
    return $this->googleArtifactRegistry;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(ArtifactConfig::class, 'Google_Service_DeveloperConnect_ArtifactConfig');
