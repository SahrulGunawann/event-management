<?php


namespace Google\Service\Transcoder;

class OriginUri extends \Google\Model
{
  
  public $dash;
  
  public $hls;

  
  public function setDash($dash)
  {
    $this->dash = $dash;
  }
  
  public function getDash()
  {
    return $this->dash;
  }
  
  public function setHls($hls)
  {
    $this->hls = $hls;
  }
  
  public function getHls()
  {
    return $this->hls;
  }
}


class_alias(OriginUri::class, 'Google_Service_Transcoder_OriginUri');
