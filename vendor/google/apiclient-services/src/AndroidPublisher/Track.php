<?php


namespace Google\Service\AndroidPublisher;

class Track extends \Google\Collection
{
  protected $collection_key = 'releases';
  protected $releasesType = TrackRelease::class;
  protected $releasesDataType = 'array';
  
  public $track;

  
  public function setReleases($releases)
  {
    $this->releases = $releases;
  }
  
  public function getReleases()
  {
    return $this->releases;
  }
  
  public function setTrack($track)
  {
    $this->track = $track;
  }
  
  public function getTrack()
  {
    return $this->track;
  }
}


class_alias(Track::class, 'Google_Service_AndroidPublisher_Track');
