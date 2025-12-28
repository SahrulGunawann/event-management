<?php


namespace Google\Service\YouTube;

class VideoPlayer extends \Google\Model
{
  
  public $embedHeight;
  
  public $embedHtml;
  
  public $embedWidth;

  
  public function setEmbedHeight($embedHeight)
  {
    $this->embedHeight = $embedHeight;
  }
  
  public function getEmbedHeight()
  {
    return $this->embedHeight;
  }
  
  public function setEmbedHtml($embedHtml)
  {
    $this->embedHtml = $embedHtml;
  }
  
  public function getEmbedHtml()
  {
    return $this->embedHtml;
  }
  
  public function setEmbedWidth($embedWidth)
  {
    $this->embedWidth = $embedWidth;
  }
  
  public function getEmbedWidth()
  {
    return $this->embedWidth;
  }
}


class_alias(VideoPlayer::class, 'Google_Service_YouTube_VideoPlayer');
