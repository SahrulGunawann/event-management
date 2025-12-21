<?php


namespace Google\Service\Transcoder;

class Audio extends \Google\Model
{
  
  public $highBoost;
  
  public $lowBoost;
  
  public $lufs;

  
  public function setHighBoost($highBoost)
  {
    $this->highBoost = $highBoost;
  }
  
  public function getHighBoost()
  {
    return $this->highBoost;
  }
  
  public function setLowBoost($lowBoost)
  {
    $this->lowBoost = $lowBoost;
  }
  
  public function getLowBoost()
  {
    return $this->lowBoost;
  }
  public function setLufs($lufs)
  {
    $this->lufs = $lufs;
  }
  public function getLufs()
  {
    return $this->lufs;
  }
}


class_alias(Audio::class, 'Google_Service_Transcoder_Audio');
