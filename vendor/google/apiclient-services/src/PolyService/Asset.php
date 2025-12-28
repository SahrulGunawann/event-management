<?php


namespace Google\Service\PolyService;

class Asset extends \Google\Collection
{
  protected $collection_key = 'formats';
  
  public $authorName;
  
  public $createTime;
  
  public $description;
  
  public $displayName;
  
  public $formats;
  protected $formatsType = Format::class;
  protected $formatsDataType = 'array';
  
  public $isCurated;
  
  public $license;
  
  public $metadata;
  
  public $name;
  
  public $presentationParams;
  protected $presentationParamsType = PresentationParams::class;
  protected $presentationParamsDataType = '';
  
  public $remixInfo;
  protected $remixInfoType = RemixInfo::class;
  protected $remixInfoDataType = '';
  
  public $thumbnail;
  protected $thumbnailType = PolyFile::class;
  protected $thumbnailDataType = '';
  
  public $updateTime;
  
  public $visibility;

  
  public function setAuthorName($authorName)
  {
    $this->authorName = $authorName;
  }
  
  public function getAuthorName()
  {
    return $this->authorName;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFormats($formats)
  {
    $this->formats = $formats;
  }
  
  public function getFormats()
  {
    return $this->formats;
  }
  
  public function setIsCurated($isCurated)
  {
    $this->isCurated = $isCurated;
  }
  
  public function getIsCurated()
  {
    return $this->isCurated;
  }
  
  public function setLicense($license)
  {
    $this->license = $license;
  }
  
  public function getLicense()
  {
    return $this->license;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPresentationParams(PresentationParams $presentationParams)
  {
    $this->presentationParams = $presentationParams;
  }
  
  public function getPresentationParams()
  {
    return $this->presentationParams;
  }
  
  public function setRemixInfo(RemixInfo $remixInfo)
  {
    $this->remixInfo = $remixInfo;
  }
  
  public function getRemixInfo()
  {
    return $this->remixInfo;
  }
  
  public function setThumbnail(PolyFile $thumbnail)
  {
    $this->thumbnail = $thumbnail;
  }
  
  public function getThumbnail()
  {
    return $this->thumbnail;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVisibility($visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(Asset::class, 'Google_Service_PolyService_Asset');
