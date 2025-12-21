<?php


namespace Google\Service\Forms;

class VideoLink extends \Google\Model
{
  
  public $displayText;
  
  public $youtubeUri;

  
  public function setDisplayText($displayText)
  {
    $this->displayText = $displayText;
  }
  
  public function getDisplayText()
  {
    return $this->displayText;
  }
  
  public function setYoutubeUri($youtubeUri)
  {
    $this->youtubeUri = $youtubeUri;
  }
  
  public function getYoutubeUri()
  {
    return $this->youtubeUri;
  }
}


class_alias(VideoLink::class, 'Google_Service_Forms_VideoLink');
