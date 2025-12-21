<?php


namespace Google\Service\DisplayVideo;

class SdfDownloadTaskMetadata extends \Google\Model
{
  
  public const VERSION_SDF_VERSION_UNSPECIFIED = 'SDF_VERSION_UNSPECIFIED';
  
  public const VERSION_SDF_VERSION_3_1 = 'SDF_VERSION_3_1';
  
  public const VERSION_SDF_VERSION_4 = 'SDF_VERSION_4';
  
  public const VERSION_SDF_VERSION_4_1 = 'SDF_VERSION_4_1';
  
  public const VERSION_SDF_VERSION_4_2 = 'SDF_VERSION_4_2';
  
  public const VERSION_SDF_VERSION_5 = 'SDF_VERSION_5';
  
  public const VERSION_SDF_VERSION_5_1 = 'SDF_VERSION_5_1';
  
  public const VERSION_SDF_VERSION_5_2 = 'SDF_VERSION_5_2';
  
  public const VERSION_SDF_VERSION_5_3 = 'SDF_VERSION_5_3';
  
  public const VERSION_SDF_VERSION_5_4 = 'SDF_VERSION_5_4';
  
  public const VERSION_SDF_VERSION_5_5 = 'SDF_VERSION_5_5';
  
  public const VERSION_SDF_VERSION_6 = 'SDF_VERSION_6';
  
  public const VERSION_SDF_VERSION_7 = 'SDF_VERSION_7';
  
  public const VERSION_SDF_VERSION_7_1 = 'SDF_VERSION_7_1';
  
  public const VERSION_SDF_VERSION_8 = 'SDF_VERSION_8';
  
  public const VERSION_SDF_VERSION_8_1 = 'SDF_VERSION_8_1';
  
  public const VERSION_SDF_VERSION_9 = 'SDF_VERSION_9';
  
  public const VERSION_SDF_VERSION_9_1 = 'SDF_VERSION_9_1';
  
  public const VERSION_SDF_VERSION_9_2 = 'SDF_VERSION_9_2';
  
  public $createTime;
  
  public $endTime;
  
  public $version;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(SdfDownloadTaskMetadata::class, 'Google_Service_DisplayVideo_SdfDownloadTaskMetadata');
