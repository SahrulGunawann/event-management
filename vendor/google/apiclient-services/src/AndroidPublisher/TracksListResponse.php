<?php


namespace Google\Service\AndroidPublisher;

class TracksListResponse extends \Google\Collection
{
  protected $collection_key = 'tracks';
  
  public $kind;
  protected $tracksType = Track::class;
  protected $tracksDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTracks($tracks)
  {
    $this->tracks = $tracks;
  }
  
  public function getTracks()
  {
    return $this->tracks;
  }
}


class_alias(TracksListResponse::class, 'Google_Service_AndroidPublisher_TracksListResponse');
