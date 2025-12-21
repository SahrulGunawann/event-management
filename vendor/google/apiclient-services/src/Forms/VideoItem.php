<?php


namespace Google\Service\Forms;

class VideoItem extends \Google\Model
{
  
  public $caption;
  protected $videoType = Video::class;
  protected $videoDataType = '';

  
  public function setCaption($caption)
  {
    $this->caption = $caption;
  }
  
  public function getCaption()
  {
    return $this->caption;
  }
  
  public function setVideo(Video $video)
  {
    $this->video = $video;
  }
  
  public function getVideo()
  {
    return $this->video;
  }
}


class_alias(VideoItem::class, 'Google_Service_Forms_VideoItem');
