<?php


namespace Google\Service\YouTube;

class PlaylistImageSnippet extends \Google\Model
{
  
  public const TYPE_hero = 'hero';
  
  public $height;
  
  public $playlistId;
  
  public $type;
  
  public $width;

  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setPlaylistId($playlistId)
  {
    $this->playlistId = $playlistId;
  }
  
  public function getPlaylistId()
  {
    return $this->playlistId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setWidth($width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(PlaylistImageSnippet::class, 'Google_Service_YouTube_PlaylistImageSnippet');
