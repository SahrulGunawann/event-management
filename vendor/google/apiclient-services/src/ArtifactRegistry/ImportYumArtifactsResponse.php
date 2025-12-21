<?php


namespace Google\Service\ArtifactRegistry;

class ImportYumArtifactsResponse extends \Google\Collection
{
  protected $collection_key = 'yumArtifacts';
  protected $errorsType = ImportYumArtifactsErrorInfo::class;
  protected $errorsDataType = 'array';
  protected $yumArtifactsType = YumArtifact::class;
  protected $yumArtifactsDataType = 'array';

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setYumArtifacts($yumArtifacts)
  {
    $this->yumArtifacts = $yumArtifacts;
  }
  
  public function getYumArtifacts()
  {
    return $this->yumArtifacts;
  }
}


class_alias(ImportYumArtifactsResponse::class, 'Google_Service_ArtifactRegistry_ImportYumArtifactsResponse');
