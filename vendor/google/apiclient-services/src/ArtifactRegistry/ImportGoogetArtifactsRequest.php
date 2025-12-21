<?php


namespace Google\Service\ArtifactRegistry;

class ImportGoogetArtifactsRequest extends \Google\Model
{
  protected $gcsSourceType = ImportGoogetArtifactsGcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setGcsSource(ImportGoogetArtifactsGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(ImportGoogetArtifactsRequest::class, 'Google_Service_ArtifactRegistry_ImportGoogetArtifactsRequest');
