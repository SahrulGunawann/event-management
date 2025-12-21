<?php


namespace Google\Service\ContainerAnalysis;

class ArtifactHashes extends \Google\Model
{
  public $sha256;

  public function setSha256($sha256)
  {
    $this->sha256 = $sha256;
  }
  public function getSha256()
  {
    return $this->sha256;
  }
}


class_alias(ArtifactHashes::class, 'Google_Service_ContainerAnalysis_ArtifactHashes');
