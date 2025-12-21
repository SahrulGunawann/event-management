<?php


namespace Google\Service\ContainerAnalysis;

class GrafeasV1beta1IntotoArtifact extends \Google\Model
{
  protected $hashesType = ArtifactHashes::class;
  protected $hashesDataType = '';
  public $resourceUri;

  
  public function setHashes(ArtifactHashes $hashes)
  {
    $this->hashes = $hashes;
  }
  
  public function getHashes()
  {
    return $this->hashes;
  }
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
}


class_alias(GrafeasV1beta1IntotoArtifact::class, 'Google_Service_ContainerAnalysis_GrafeasV1beta1IntotoArtifact');
