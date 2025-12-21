<?php


namespace Google\Service\YouTube;

class PlaylistImage extends \Google\Model
{
  
  public $id;
  
  public $kind;
  protected $snippetType = PlaylistImageSnippet::class;
  protected $snippetDataType = '';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSnippet(PlaylistImageSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(PlaylistImage::class, 'Google_Service_YouTube_PlaylistImage');
