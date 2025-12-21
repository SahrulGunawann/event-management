<?php


namespace Google\Service\YouTube;

class Playlist extends \Google\Model
{
  protected $contentDetailsType = PlaylistContentDetails::class;
  protected $contentDetailsDataType = '';
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $localizationsType = PlaylistLocalization::class;
  protected $localizationsDataType = 'map';
  protected $playerType = PlaylistPlayer::class;
  protected $playerDataType = '';
  protected $snippetType = PlaylistSnippet::class;
  protected $snippetDataType = '';
  protected $statusType = PlaylistStatus::class;
  protected $statusDataType = '';

  
  public function setContentDetails(PlaylistContentDetails $contentDetails)
  {
    $this->contentDetails = $contentDetails;
  }
  
  public function getContentDetails()
  {
    return $this->contentDetails;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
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
  
  public function setLocalizations($localizations)
  {
    $this->localizations = $localizations;
  }
  
  public function getLocalizations()
  {
    return $this->localizations;
  }
  
  public function setPlayer(PlaylistPlayer $player)
  {
    $this->player = $player;
  }
  
  public function getPlayer()
  {
    return $this->player;
  }
  
  public function setSnippet(PlaylistSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setStatus(PlaylistStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(Playlist::class, 'Google_Service_YouTube_Playlist');
