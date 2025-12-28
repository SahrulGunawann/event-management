<?php


namespace Google\Service\YouTube;

class CdnSettings extends \Google\Model
{
  public const FRAME_RATE_value_30fps = '30fps';
  public const FRAME_RATE_value_60fps = '60fps';
  public const FRAME_RATE_variable = 'variable';
  public const INGESTION_TYPE_rtmp = 'rtmp';
  public const INGESTION_TYPE_dash = 'dash';
  public const INGESTION_TYPE_webrtc = 'webrtc';
  public const INGESTION_TYPE_hls = 'hls';
  public const RESOLUTION_value_240p = '240p';
  public const RESOLUTION_value_360p = '360p';
  public const RESOLUTION_value_480p = '480p';
  public const RESOLUTION_value_720p = '720p';
  public const RESOLUTION_value_1080p = '1080p';
  public const RESOLUTION_value_1440p = '1440p';
  public const RESOLUTION_value_2160p = '2160p';
  public const RESOLUTION_variable = 'variable';
  
  public $format;
  
  public $frameRate;
  protected $ingestionInfoType = IngestionInfo::class;
  protected $ingestionInfoDataType = '';
  
  public $ingestionType;
  
  public $resolution;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setFrameRate($frameRate)
  {
    $this->frameRate = $frameRate;
  }
  
  public function getFrameRate()
  {
    return $this->frameRate;
  }
  
  public function setIngestionInfo(IngestionInfo $ingestionInfo)
  {
    $this->ingestionInfo = $ingestionInfo;
  }
  
  public function getIngestionInfo()
  {
    return $this->ingestionInfo;
  }
  
  public function setIngestionType($ingestionType)
  {
    $this->ingestionType = $ingestionType;
  }
  
  public function getIngestionType()
  {
    return $this->ingestionType;
  }
  
  public function setResolution($resolution)
  {
    $this->resolution = $resolution;
  }
  
  public function getResolution()
  {
    return $this->resolution;
  }
}


class_alias(CdnSettings::class, 'Google_Service_YouTube_CdnSettings');
