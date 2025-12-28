<?php


namespace Google\Service\Transcoder;

class DrmSystems extends \Google\Model
{
  protected $clearkeyType = Clearkey::class;
  protected $clearkeyDataType = '';
  protected $fairplayType = Fairplay::class;
  protected $fairplayDataType = '';
  protected $playreadyType = Playready::class;
  protected $playreadyDataType = '';
  protected $widevineType = Widevine::class;
  protected $widevineDataType = '';

  
  public function setClearkey(Clearkey $clearkey)
  {
    $this->clearkey = $clearkey;
  }
  
  public function getClearkey()
  {
    return $this->clearkey;
  }
  
  public function setFairplay(Fairplay $fairplay)
  {
    $this->fairplay = $fairplay;
  }
  
  public function getFairplay()
  {
    return $this->fairplay;
  }
  
  public function setPlayready(Playready $playready)
  {
    $this->playready = $playready;
  }
  
  public function getPlayready()
  {
    return $this->playready;
  }
  
  public function setWidevine(Widevine $widevine)
  {
    $this->widevine = $widevine;
  }
  
  public function getWidevine()
  {
    return $this->widevine;
  }
}


class_alias(DrmSystems::class, 'Google_Service_Transcoder_DrmSystems');
