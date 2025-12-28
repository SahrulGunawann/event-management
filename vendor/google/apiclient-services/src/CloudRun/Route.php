<?php


namespace Google\Service\CloudRun;

class Route extends \Google\Model
{
  
  public $apiVersion;
  
  public $kind;
  protected $metadataType = ObjectMeta::class;
  protected $metadataDataType = '';
  protected $specType = RouteSpec::class;
  protected $specDataType = '';
  protected $statusType = RouteStatus::class;
  protected $statusDataType = '';

  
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
  
  public function setMetadata(ObjectMeta $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setSpec(RouteSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
  
  public function setStatus(RouteStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(Route::class, 'Google_Service_CloudRun_Route');
