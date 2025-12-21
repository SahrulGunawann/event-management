<?php


namespace Google\Service\Transcoder;

class Denoise extends \Google\Model
{
  
  public $strength;
  
  public $tune;

  public function setStrength($strength)
  {
    $this->strength = $strength;
  }
  public function getStrength()
  {
    return $this->strength;
  }
  
  public function setTune($tune)
  {
    $this->tune = $tune;
  }
  
  public function getTune()
  {
    return $this->tune;
  }
}


class_alias(Denoise::class, 'Google_Service_Transcoder_Denoise');
