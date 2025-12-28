<?php


namespace Google\Service\CertificateAuthorityService;

class ObjectId extends \Google\Collection
{
  protected $collection_key = 'objectIdPath';
  
  public $objectIdPath;

  
  public function setObjectIdPath($objectIdPath)
  {
    $this->objectIdPath = $objectIdPath;
  }
  
  public function getObjectIdPath()
  {
    return $this->objectIdPath;
  }
}


class_alias(ObjectId::class, 'Google_Service_CertificateAuthorityService_ObjectId');
