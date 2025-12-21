<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1EntityMetadata extends \Google\Model
{
  
  public $createdAt;
  
  public $lastModifiedAt;
  
  public $subType;

  
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  
  public function setLastModifiedAt($lastModifiedAt)
  {
    $this->lastModifiedAt = $lastModifiedAt;
  }
  
  public function getLastModifiedAt()
  {
    return $this->lastModifiedAt;
  }
  
  public function setSubType($subType)
  {
    $this->subType = $subType;
  }
  
  public function getSubType()
  {
    return $this->subType;
  }
}


class_alias(GoogleCloudApigeeV1EntityMetadata::class, 'Google_Service_Apigee_GoogleCloudApigeeV1EntityMetadata');
