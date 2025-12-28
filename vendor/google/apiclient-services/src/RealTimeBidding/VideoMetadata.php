<?php


namespace Google\Service\RealTimeBidding;

class VideoMetadata extends \Google\Collection
{
  
  public const VAST_VERSION_VAST_VERSION_UNSPECIFIED = 'VAST_VERSION_UNSPECIFIED';
  
  public const VAST_VERSION_VAST_VERSION_1_0 = 'VAST_VERSION_1_0';
  
  public const VAST_VERSION_VAST_VERSION_2_0 = 'VAST_VERSION_2_0';
  
  public const VAST_VERSION_VAST_VERSION_3_0 = 'VAST_VERSION_3_0';
  
  public const VAST_VERSION_VAST_VERSION_4_0 = 'VAST_VERSION_4_0';
  protected $collection_key = 'mediaFiles';
  
  public $duration;
  
  public $isValidVast;
  
  public $isVpaid;
  protected $mediaFilesType = MediaFile::class;
  protected $mediaFilesDataType = 'array';
  
  public $skipOffset;
  
  public $vastVersion;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setIsValidVast($isValidVast)
  {
    $this->isValidVast = $isValidVast;
  }
  
  public function getIsValidVast()
  {
    return $this->isValidVast;
  }
  
  public function setIsVpaid($isVpaid)
  {
    $this->isVpaid = $isVpaid;
  }
  
  public function getIsVpaid()
  {
    return $this->isVpaid;
  }
  
  public function setMediaFiles($mediaFiles)
  {
    $this->mediaFiles = $mediaFiles;
  }
  
  public function getMediaFiles()
  {
    return $this->mediaFiles;
  }
  
  public function setSkipOffset($skipOffset)
  {
    $this->skipOffset = $skipOffset;
  }
  
  public function getSkipOffset()
  {
    return $this->skipOffset;
  }
  
  public function setVastVersion($vastVersion)
  {
    $this->vastVersion = $vastVersion;
  }
  
  public function getVastVersion()
  {
    return $this->vastVersion;
  }
}


class_alias(VideoMetadata::class, 'Google_Service_RealTimeBidding_VideoMetadata');
