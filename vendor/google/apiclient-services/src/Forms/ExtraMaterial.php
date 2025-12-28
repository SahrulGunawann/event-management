<?php


namespace Google\Service\Forms;

class ExtraMaterial extends \Google\Model
{
  protected $linkType = TextLink::class;
  protected $linkDataType = '';
  protected $videoType = VideoLink::class;
  protected $videoDataType = '';

  
  public function setLink(TextLink $link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setVideo(VideoLink $video)
  {
    $this->video = $video;
  }
  
  public function getVideo()
  {
    return $this->video;
  }
}


class_alias(ExtraMaterial::class, 'Google_Service_Forms_ExtraMaterial');
