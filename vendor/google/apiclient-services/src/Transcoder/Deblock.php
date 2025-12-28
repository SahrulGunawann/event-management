<?php


namespace Google\Service\Transcoder;

class Deblock extends \Google\Model
{
  
  public $enabled;
  
  public $strength;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  public function setStrength($strength)
  {
    $this->strength = $strength;
  }
  public function getStrength()
  {
    return $this->strength;
  }
}


class_alias(Deblock::class, 'Google_Service_Transcoder_Deblock');
