<?php


namespace Google\Service\AndroidManagement;

class AppTrackInfo extends \Google\Model
{
  
  public $trackAlias;
  
  public $trackId;

  
  public function setTrackAlias($trackAlias)
  {
    $this->trackAlias = $trackAlias;
  }
  
  public function getTrackAlias()
  {
    return $this->trackAlias;
  }
  
  public function setTrackId($trackId)
  {
    $this->trackId = $trackId;
  }
  
  public function getTrackId()
  {
    return $this->trackId;
  }
}


class_alias(AppTrackInfo::class, 'Google_Service_AndroidManagement_AppTrackInfo');
