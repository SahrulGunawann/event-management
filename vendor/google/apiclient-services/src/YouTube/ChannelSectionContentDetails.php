<?php


namespace Google\Service\YouTube;

class ChannelSectionContentDetails extends \Google\Collection
{
  protected $collection_key = 'playlists';
  
  public $channels;
  
  public $playlists;

  
  public function setChannels($channels)
  {
    $this->channels = $channels;
  }
  
  public function getChannels()
  {
    return $this->channels;
  }
  
  public function setPlaylists($playlists)
  {
    $this->playlists = $playlists;
  }
  
  public function getPlaylists()
  {
    return $this->playlists;
  }
}


class_alias(ChannelSectionContentDetails::class, 'Google_Service_YouTube_ChannelSectionContentDetails');
