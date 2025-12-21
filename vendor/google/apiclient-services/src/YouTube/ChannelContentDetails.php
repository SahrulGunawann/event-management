<?php


namespace Google\Service\YouTube;

class ChannelContentDetails extends \Google\Model
{
  protected $relatedPlaylistsType = ChannelContentDetailsRelatedPlaylists::class;
  protected $relatedPlaylistsDataType = '';

  
  public function setRelatedPlaylists(ChannelContentDetailsRelatedPlaylists $relatedPlaylists)
  {
    $this->relatedPlaylists = $relatedPlaylists;
  }
  
  public function getRelatedPlaylists()
  {
    return $this->relatedPlaylists;
  }
}


class_alias(ChannelContentDetails::class, 'Google_Service_YouTube_ChannelContentDetails');
