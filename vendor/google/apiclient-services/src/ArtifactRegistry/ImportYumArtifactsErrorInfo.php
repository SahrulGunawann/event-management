<?php


namespace Google\Service\ArtifactRegistry;

class ImportYumArtifactsErrorInfo extends \Google\Model
{
  protected $errorType = Status::class;
  protected $errorDataType = '';
  protected $gcsSourceType = ImportYumArtifactsGcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setGcsSource(ImportYumArtifactsGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(ImportYumArtifactsErrorInfo::class, 'Google_Service_ArtifactRegistry_ImportYumArtifactsErrorInfo');
