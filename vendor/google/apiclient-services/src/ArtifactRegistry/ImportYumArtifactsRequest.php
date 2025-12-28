<?php


namespace Google\Service\ArtifactRegistry;

class ImportYumArtifactsRequest extends \Google\Model
{
  protected $gcsSourceType = ImportYumArtifactsGcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setGcsSource(ImportYumArtifactsGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(ImportYumArtifactsRequest::class, 'Google_Service_ArtifactRegistry_ImportYumArtifactsRequest');
