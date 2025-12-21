<?php


namespace Google\Service\ArtifactRegistry;

class ImportAptArtifactsErrorInfo extends \Google\Model
{
  protected $errorType = Status::class;
  protected $errorDataType = '';
  protected $gcsSourceType = ImportAptArtifactsGcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setGcsSource(ImportAptArtifactsGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(ImportAptArtifactsErrorInfo::class, 'Google_Service_ArtifactRegistry_ImportAptArtifactsErrorInfo');
