<?php


namespace Google\Service\ArtifactRegistry;

class ImportAptArtifactsResponse extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $aptArtifactsType = AptArtifact::class;
  protected $aptArtifactsDataType = 'array';
  protected $errorsType = ImportAptArtifactsErrorInfo::class;
  protected $errorsDataType = 'array';

  
  public function setAptArtifacts($aptArtifacts)
  {
    $this->aptArtifacts = $aptArtifacts;
  }
  
  public function getAptArtifacts()
  {
    return $this->aptArtifacts;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(ImportAptArtifactsResponse::class, 'Google_Service_ArtifactRegistry_ImportAptArtifactsResponse');
