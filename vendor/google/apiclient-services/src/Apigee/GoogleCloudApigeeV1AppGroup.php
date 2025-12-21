<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1AppGroup extends \Google\Collection
{
  protected $collection_key = 'attributes';
  
  public $appGroupId;
  protected $attributesType = GoogleCloudApigeeV1Attribute::class;
  protected $attributesDataType = 'array';
  
  public $channelId;
  
  public $channelUri;
  
  public $createdAt;
  
  public $displayName;
  
  public $lastModifiedAt;
  
  public $name;
  
  public $organization;
  
  public $status;

  
  public function setAppGroupId($appGroupId)
  {
    $this->appGroupId = $appGroupId;
  }
  
  public function getAppGroupId()
  {
    return $this->appGroupId;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  
  public function getChannelId()
  {
    return $this->channelId;
  }
  
  public function setChannelUri($channelUri)
  {
    $this->channelUri = $channelUri;
  }
  
  public function getChannelUri()
  {
    return $this->channelUri;
  }
  
  public function setCreatedAt($createdAt)
  {
    $this->createdAt = $createdAt;
  }
  
  public function getCreatedAt()
  {
    return $this->createdAt;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLastModifiedAt($lastModifiedAt)
  {
    $this->lastModifiedAt = $lastModifiedAt;
  }
  
  public function getLastModifiedAt()
  {
    return $this->lastModifiedAt;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrganization($organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleCloudApigeeV1AppGroup::class, 'Google_Service_Apigee_GoogleCloudApigeeV1AppGroup');
