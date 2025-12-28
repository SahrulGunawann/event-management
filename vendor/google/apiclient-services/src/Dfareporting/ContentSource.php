<?php


namespace Google\Service\Dfareporting;

class ContentSource extends \Google\Model
{
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_UNSPECIFIED = 'RESOURCE_TYPE_UNSPECIFIED';
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_GOOGLE_SPREADSHEET = 'RESOURCE_TYPE_GOOGLE_SPREADSHEET';
  
  public const RESOURCE_TYPE_RESOURCE_TYPE_REMOTE_FILE = 'RESOURCE_TYPE_REMOTE_FILE';
  
  public $contentSourceName;
  protected $createInfoType = LastModifiedInfo::class;
  protected $createInfoDataType = '';
  protected $lastModifiedInfoType = LastModifiedInfo::class;
  protected $lastModifiedInfoDataType = '';
  protected $metaDataType = ContentSourceMetaData::class;
  protected $metaDataDataType = '';
  
  public $resourceLink;
  
  public $resourceType;

  
  public function setContentSourceName($contentSourceName)
  {
    $this->contentSourceName = $contentSourceName;
  }
  
  public function getContentSourceName()
  {
    return $this->contentSourceName;
  }
  
  public function setCreateInfo(LastModifiedInfo $createInfo)
  {
    $this->createInfo = $createInfo;
  }
  
  public function getCreateInfo()
  {
    return $this->createInfo;
  }
  
  public function setLastModifiedInfo(LastModifiedInfo $lastModifiedInfo)
  {
    $this->lastModifiedInfo = $lastModifiedInfo;
  }
  
  public function getLastModifiedInfo()
  {
    return $this->lastModifiedInfo;
  }
  
  public function setMetaData(ContentSourceMetaData $metaData)
  {
    $this->metaData = $metaData;
  }
  
  public function getMetaData()
  {
    return $this->metaData;
  }
  
  public function setResourceLink($resourceLink)
  {
    $this->resourceLink = $resourceLink;
  }
  
  public function getResourceLink()
  {
    return $this->resourceLink;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
}


class_alias(ContentSource::class, 'Google_Service_Dfareporting_ContentSource');
