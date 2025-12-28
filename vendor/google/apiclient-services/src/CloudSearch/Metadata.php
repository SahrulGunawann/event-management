<?php


namespace Google\Service\CloudSearch;

class Metadata extends \Google\Collection
{
  protected $collection_key = 'fields';
  
  public $createTime;
  protected $displayOptionsType = ResultDisplayMetadata::class;
  protected $displayOptionsDataType = '';
  protected $fieldsType = NamedProperty::class;
  protected $fieldsDataType = 'array';
  
  public $mimeType;
  
  public $objectType;
  protected $ownerType = Person::class;
  protected $ownerDataType = '';
  protected $sourceType = Source::class;
  protected $sourceDataType = '';
  
  public $thumbnailUrl;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayOptions(ResultDisplayMetadata $displayOptions)
  {
    $this->displayOptions = $displayOptions;
  }
  
  public function getDisplayOptions()
  {
    return $this->displayOptions;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setObjectType($objectType)
  {
    $this->objectType = $objectType;
  }
  
  public function getObjectType()
  {
    return $this->objectType;
  }
  
  public function setOwner(Person $owner)
  {
    $this->owner = $owner;
  }
  
  public function getOwner()
  {
    return $this->owner;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setThumbnailUrl($thumbnailUrl)
  {
    $this->thumbnailUrl = $thumbnailUrl;
  }
  
  public function getThumbnailUrl()
  {
    return $this->thumbnailUrl;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Metadata::class, 'Google_Service_CloudSearch_Metadata');
