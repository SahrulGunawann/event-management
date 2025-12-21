<?php


namespace Google\Service\VMwareEngine;

class MountDatastoreRequest extends \Google\Model
{
  protected $datastoreMountConfigType = DatastoreMountConfig::class;
  protected $datastoreMountConfigDataType = '';
  
  public $ignoreColocation;
  
  public $requestId;

  
  public function setDatastoreMountConfig(DatastoreMountConfig $datastoreMountConfig)
  {
    $this->datastoreMountConfig = $datastoreMountConfig;
  }
  
  public function getDatastoreMountConfig()
  {
    return $this->datastoreMountConfig;
  }
  
  public function setIgnoreColocation($ignoreColocation)
  {
    $this->ignoreColocation = $ignoreColocation;
  }
  
  public function getIgnoreColocation()
  {
    return $this->ignoreColocation;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(MountDatastoreRequest::class, 'Google_Service_VMwareEngine_MountDatastoreRequest');
