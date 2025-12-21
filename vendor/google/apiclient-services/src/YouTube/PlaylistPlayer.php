<?php


namespace Google\Service\YouTube;

class PlaylistPlayer extends \Google\Model
{
  
  public $embedHtml;

  
  public function setEmbedHtml($embedHtml)
  {
    $this->embedHtml = $embedHtml;
  }
  
  public function getEmbedHtml()
  {
    return $this->embedHtml;
  }
}


class_alias(PlaylistPlayer::class, 'Google_Service_YouTube_PlaylistPlayer');
