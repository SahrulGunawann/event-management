<?php


namespace Google\Service\Transcoder;

class Fmp4Config extends \Google\Model
{
  
  public $codecTag;

  
  public function setCodecTag($codecTag)
  {
    $this->codecTag = $codecTag;
  }
  
  public function getCodecTag()
  {
    return $this->codecTag;
  }
}


class_alias(Fmp4Config::class, 'Google_Service_Transcoder_Fmp4Config');
