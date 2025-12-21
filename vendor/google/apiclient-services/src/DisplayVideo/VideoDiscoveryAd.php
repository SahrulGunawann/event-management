<?php


namespace Google\Service\DisplayVideo;

class VideoDiscoveryAd extends \Google\Model
{
  
  public const THUMBNAIL_THUMBNAIL_UNSPECIFIED = 'THUMBNAIL_UNSPECIFIED';
  
  public const THUMBNAIL_THUMBNAIL_DEFAULT = 'THUMBNAIL_DEFAULT';
  
  public const THUMBNAIL_THUMBNAIL_1 = 'THUMBNAIL_1';
  
  public const THUMBNAIL_THUMBNAIL_2 = 'THUMBNAIL_2';
  
  public const THUMBNAIL_THUMBNAIL_3 = 'THUMBNAIL_3';
  
  public $description1;
  
  public $description2;
  
  public $headline;
  
  public $thumbnail;
  protected $videoType = YoutubeVideoDetails::class;
  protected $videoDataType = '';

  
  public function setDescription1($description1)
  {
    $this->description1 = $description1;
  }
  
  public function getDescription1()
  {
    return $this->description1;
  }
  
  public function setDescription2($description2)
  {
    $this->description2 = $description2;
  }
  
  public function getDescription2()
  {
    return $this->description2;
  }
  
  public function setHeadline($headline)
  {
    $this->headline = $headline;
  }
  
  public function getHeadline()
  {
    return $this->headline;
  }
  
  public function setThumbnail($thumbnail)
  {
    $this->thumbnail = $thumbnail;
  }
  
  public function getThumbnail()
  {
    return $this->thumbnail;
  }
  
  public function setVideo(YoutubeVideoDetails $video)
  {
    $this->video = $video;
  }
  
  public function getVideo()
  {
    return $this->video;
  }
}


class_alias(VideoDiscoveryAd::class, 'Google_Service_DisplayVideo_VideoDiscoveryAd');
