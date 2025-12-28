<?php


namespace Google\Service\RealTimeBidding;

class VideoContent extends \Google\Model
{
  protected $videoMetadataType = VideoMetadata::class;
  protected $videoMetadataDataType = '';
  
  public $videoUrl;
  
  public $videoVastXml;

  
  public function setVideoMetadata(VideoMetadata $videoMetadata)
  {
    $this->videoMetadata = $videoMetadata;
  }
  
  public function getVideoMetadata()
  {
    return $this->videoMetadata;
  }
  
  public function setVideoUrl($videoUrl)
  {
    $this->videoUrl = $videoUrl;
  }
  
  public function getVideoUrl()
  {
    return $this->videoUrl;
  }
  
  public function setVideoVastXml($videoVastXml)
  {
    $this->videoVastXml = $videoVastXml;
  }
  
  public function getVideoVastXml()
  {
    return $this->videoVastXml;
  }
}


class_alias(VideoContent::class, 'Google_Service_RealTimeBidding_VideoContent');
