<?php


namespace Google\Service\ContainerAnalysis;

class ArtifactRule extends \Google\Collection
{
  protected $collection_key = 'artifactRule';
  public $artifactRule;

  public function setArtifactRule($artifactRule)
  {
    $this->artifactRule = $artifactRule;
  }
  public function getArtifactRule()
  {
    return $this->artifactRule;
  }
}


class_alias(ArtifactRule::class, 'Google_Service_ContainerAnalysis_ArtifactRule');
