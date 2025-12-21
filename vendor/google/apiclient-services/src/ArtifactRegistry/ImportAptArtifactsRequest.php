<?php


namespace Google\Service\ArtifactRegistry;

class ImportAptArtifactsRequest extends \Google\Model
{
  protected $gcsSourceType = ImportAptArtifactsGcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setGcsSource(ImportAptArtifactsGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(ImportAptArtifactsRequest::class, 'Google_Service_ArtifactRegistry_ImportAptArtifactsRequest');
