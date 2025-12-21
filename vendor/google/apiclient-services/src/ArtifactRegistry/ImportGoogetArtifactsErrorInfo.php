<?php


namespace Google\Service\ArtifactRegistry;

class ImportGoogetArtifactsErrorInfo extends \Google\Model
{
  protected $errorType = Status::class;
  protected $errorDataType = '';
  protected $gcsSourceType = ImportGoogetArtifactsGcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setGcsSource(ImportGoogetArtifactsGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(ImportGoogetArtifactsErrorInfo::class, 'Google_Service_ArtifactRegistry_ImportGoogetArtifactsErrorInfo');
