<?php


namespace Google\Service\Dfareporting;

class VideoFormatsListResponse extends \Google\Collection
{
  protected $collection_key = 'videoFormats';
  
  public $kind;
  protected $videoFormatsType = VideoFormat::class;
  protected $videoFormatsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setVideoFormats($videoFormats)
  {
    $this->videoFormats = $videoFormats;
  }
  
  public function getVideoFormats()
  {
    return $this->videoFormats;
  }
}


class_alias(VideoFormatsListResponse::class, 'Google_Service_Dfareporting_VideoFormatsListResponse');
