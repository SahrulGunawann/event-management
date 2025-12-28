<?php


namespace Google\Service\CloudHealthcare;

class UserDataMapping extends \Google\Collection
{
  protected $collection_key = 'resourceAttributes';
  
  public $archiveTime;
  
  public $archived;
  
  public $dataId;
  
  public $name;
  protected $resourceAttributesType = Attribute::class;
  protected $resourceAttributesDataType = 'array';
  
  public $userId;

  
  public function setArchiveTime($archiveTime)
  {
    $this->archiveTime = $archiveTime;
  }
  
  public function getArchiveTime()
  {
    return $this->archiveTime;
  }
  
  public function setArchived($archived)
  {
    $this->archived = $archived;
  }
  
  public function getArchived()
  {
    return $this->archived;
  }
  
  public function setDataId($dataId)
  {
    $this->dataId = $dataId;
  }
  
  public function getDataId()
  {
    return $this->dataId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceAttributes($resourceAttributes)
  {
    $this->resourceAttributes = $resourceAttributes;
  }
  
  public function getResourceAttributes()
  {
    return $this->resourceAttributes;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(UserDataMapping::class, 'Google_Service_CloudHealthcare_UserDataMapping');
