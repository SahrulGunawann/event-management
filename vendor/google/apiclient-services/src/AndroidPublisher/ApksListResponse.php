<?php


namespace Google\Service\AndroidPublisher;

class ApksListResponse extends \Google\Collection
{
  protected $collection_key = 'apks';
  protected $apksType = Apk::class;
  protected $apksDataType = 'array';
  
  public $kind;

  
  public function setApks($apks)
  {
    $this->apks = $apks;
  }
  
  public function getApks()
  {
    return $this->apks;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ApksListResponse::class, 'Google_Service_AndroidPublisher_ApksListResponse');
