<?php


namespace Google\Service\ServiceConsumerManagement;

class AttachTenantProjectRequest extends \Google\Model
{
  
  public $externalResource;
  
  public $reservedResource;
  
  public $tag;

  
  public function setExternalResource($externalResource)
  {
    $this->externalResource = $externalResource;
  }
  
  public function getExternalResource()
  {
    return $this->externalResource;
  }
  
  public function setReservedResource($reservedResource)
  {
    $this->reservedResource = $reservedResource;
  }
  
  public function getReservedResource()
  {
    return $this->reservedResource;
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


class_alias(AttachTenantProjectRequest::class, 'Google_Service_ServiceConsumerManagement_AttachTenantProjectRequest');
