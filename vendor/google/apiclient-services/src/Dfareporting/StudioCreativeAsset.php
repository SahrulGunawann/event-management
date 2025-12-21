<?php


namespace Google\Service\Dfareporting;

class StudioCreativeAsset extends \Google\Model
{
  
  public const TYPE_UNKNOWN_TYPE = 'UNKNOWN_TYPE';
  
  public const TYPE_HTML = 'HTML';
  
  public const TYPE_VIDEO = 'VIDEO';
  
  public const TYPE_IMAGE = 'IMAGE';
  
  public const TYPE_FONT = 'FONT';
  protected $createInfoType = LastModifiedInfo::class;
  protected $createInfoDataType = '';
  
  public $filename;
  
  public $filesize;
  
  public $id;
  protected $lastModifiedInfoType = LastModifiedInfo::class;
  protected $lastModifiedInfoDataType = '';
  
  public $studioAccountId;
  
  public $studioAdvertiserId;
  
  public $studioCreativeId;
  
  public $type;
  protected $videoProcessingDataType = VideoProcessingData::class;
  protected $videoProcessingDataDataType = '';

  
  public function setCreateInfo(LastModifiedInfo $createInfo)
  {
    $this->createInfo = $createInfo;
  }
  
  public function getCreateInfo()
  {
    return $this->createInfo;
  }
  
  public function setFilename($filename)
  {
    $this->filename = $filename;
  }
  
  public function getFilename()
  {
    return $this->filename;
  }
  
  public function setFilesize($filesize)
  {
    $this->filesize = $filesize;
  }
  
  public function getFilesize()
  {
    return $this->filesize;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLastModifiedInfo(LastModifiedInfo $lastModifiedInfo)
  {
    $this->lastModifiedInfo = $lastModifiedInfo;
  }
  
  public function getLastModifiedInfo()
  {
    return $this->lastModifiedInfo;
  }
  
  public function setStudioAccountId($studioAccountId)
  {
    $this->studioAccountId = $studioAccountId;
  }
  
  public function getStudioAccountId()
  {
    return $this->studioAccountId;
  }
  
  public function setStudioAdvertiserId($studioAdvertiserId)
  {
    $this->studioAdvertiserId = $studioAdvertiserId;
  }
  
  public function getStudioAdvertiserId()
  {
    return $this->studioAdvertiserId;
  }
  
  public function setStudioCreativeId($studioCreativeId)
  {
    $this->studioCreativeId = $studioCreativeId;
  }
  
  public function getStudioCreativeId()
  {
    return $this->studioCreativeId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVideoProcessingData(VideoProcessingData $videoProcessingData)
  {
    $this->videoProcessingData = $videoProcessingData;
  }
  
  public function getVideoProcessingData()
  {
    return $this->videoProcessingData;
  }
}


class_alias(StudioCreativeAsset::class, 'Google_Service_Dfareporting_StudioCreativeAsset');
