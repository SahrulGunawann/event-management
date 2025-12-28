<?php


namespace Google\Service\ArtifactRegistry;

class UploadAptArtifactResponse extends \Google\Collection
{
  protected $collection_key = 'aptArtifacts';
  protected $aptArtifactsType = AptArtifact::class;
  protected $aptArtifactsDataType = 'array';

  
  public function setAptArtifacts($aptArtifacts)
  {
    $this->aptArtifacts = $aptArtifacts;
  }
  
  public function getAptArtifacts()
  {
    return $this->aptArtifacts;
  }
}


class_alias(UploadAptArtifactResponse::class, 'Google_Service_ArtifactRegistry_UploadAptArtifactResponse');
