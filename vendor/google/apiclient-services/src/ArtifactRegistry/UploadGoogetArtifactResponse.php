<?php


namespace Google\Service\ArtifactRegistry;

class UploadGoogetArtifactResponse extends \Google\Collection
{
  protected $collection_key = 'googetArtifacts';
  protected $googetArtifactsType = GoogetArtifact::class;
  protected $googetArtifactsDataType = 'array';

  
  public function setGoogetArtifacts($googetArtifacts)
  {
    $this->googetArtifacts = $googetArtifacts;
  }
  
  public function getGoogetArtifacts()
  {
    return $this->googetArtifacts;
  }
}


class_alias(UploadGoogetArtifactResponse::class, 'Google_Service_ArtifactRegistry_UploadGoogetArtifactResponse');
