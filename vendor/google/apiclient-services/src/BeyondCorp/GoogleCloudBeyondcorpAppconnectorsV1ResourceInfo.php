<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1ResourceInfo extends \Google\Collection
{
  
  public const STATUS_HEALTH_STATUS_UNSPECIFIED = 'HEALTH_STATUS_UNSPECIFIED';
  
  public const STATUS_HEALTHY = 'HEALTHY';
  
  public const STATUS_UNHEALTHY = 'UNHEALTHY';
  
  public const STATUS_UNRESPONSIVE = 'UNRESPONSIVE';
  
  public const STATUS_DEGRADED = 'DEGRADED';
  protected $collection_key = 'sub';
  
  public $id;
  
  public $resource;
  
  public $status;
  protected $subType = GoogleCloudBeyondcorpAppconnectorsV1ResourceInfo::class;
  protected $subDataType = 'array';
  
  public $time;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSub($sub)
  {
    $this->sub = $sub;
  }
  
  public function getSub()
  {
    return $this->sub;
  }
  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
}


class_alias(GoogleCloudBeyondcorpAppconnectorsV1ResourceInfo::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1ResourceInfo');
