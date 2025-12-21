<?php


namespace Google\Service\ArtifactRegistry;

class ImportGoogetArtifactsResponse extends \Google\Collection
{
  protected $collection_key = 'googetArtifacts';
  protected $errorsType = ImportGoogetArtifactsErrorInfo::class;
  protected $errorsDataType = 'array';
  protected $googetArtifactsType = GoogetArtifact::class;
  protected $googetArtifactsDataType = 'array';

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setGoogetArtifacts($googetArtifacts)
  {
    $this->googetArtifacts = $googetArtifacts;
  }
  
  public function getGoogetArtifacts()
  {
    return $this->googetArtifacts;
  }
}


class_alias(ImportGoogetArtifactsResponse::class, 'Google_Service_ArtifactRegistry_ImportGoogetArtifactsResponse');
