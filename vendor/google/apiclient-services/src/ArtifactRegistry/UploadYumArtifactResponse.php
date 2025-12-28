<?php


namespace Google\Service\ArtifactRegistry;

class UploadYumArtifactResponse extends \Google\Collection
{
  protected $collection_key = 'yumArtifacts';
  protected $yumArtifactsType = YumArtifact::class;
  protected $yumArtifactsDataType = 'array';

  
  public function setYumArtifacts($yumArtifacts)
  {
    $this->yumArtifacts = $yumArtifacts;
  }
  
  public function getYumArtifacts()
  {
    return $this->yumArtifacts;
  }
}


class_alias(UploadYumArtifactResponse::class, 'Google_Service_ArtifactRegistry_UploadYumArtifactResponse');
