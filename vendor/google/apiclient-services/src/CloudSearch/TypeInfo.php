<?php


namespace Google\Service\CloudSearch;

class TypeInfo extends \Google\Model
{
  protected $videoInfoType = VideoInfo::class;
  protected $videoInfoDataType = '';

  
  public function setVideoInfo(VideoInfo $videoInfo)
  {
    $this->videoInfo = $videoInfo;
  }
  
  public function getVideoInfo()
  {
    return $this->videoInfo;
  }
}


class_alias(TypeInfo::class, 'Google_Service_CloudSearch_TypeInfo');
