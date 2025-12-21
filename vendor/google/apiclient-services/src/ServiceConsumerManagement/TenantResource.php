<?php


namespace Google\Service\ServiceConsumerManagement;

class TenantResource extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_PENDING_CREATE = 'PENDING_CREATE';
  
  public const STATUS_ACTIVE = 'ACTIVE';
  
  public const STATUS_PENDING_DELETE = 'PENDING_DELETE';
  
  public const STATUS_FAILED = 'FAILED';
  
  public const STATUS_DELETED = 'DELETED';
  
  public $resource;
  
  public $status;
  
  public $tag;

  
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
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(TenantResource::class, 'Google_Service_ServiceConsumerManagement_TenantResource');
