<?php


namespace Google\Service\Texttospeech;

class Turn extends \Google\Model
{
  
  public $speaker;
  
  public $text;

  
  public function setSpeaker($speaker)
  {
    $this->speaker = $speaker;
  }
  
  public function getSpeaker()
  {
    return $this->speaker;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(Turn::class, 'Google_Service_Texttospeech_Turn');
