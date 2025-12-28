<?php


namespace Google\Service\CloudBuild;

class NotifierConfig extends \Google\Model
{
  
  public $apiVersion;
  
  public $kind;
  protected $metadataType = NotifierMetadata::class;
  protected $metadataDataType = '';
  public $metadata;
  protected $specType = NotifierSpec::class;
  protected $specDataType = '';
  public $spec;

  
  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  
  public function getApiVersion()
  {
    return $this->apiVersion;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMetadata(NotifierMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setSpec(NotifierSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(NotifierConfig::class, 'Google_Service_CloudBuild_NotifierConfig');
