<?php


namespace Google\Service\Texttospeech;

class MultiSpeakerMarkup extends \Google\Collection
{
  protected $collection_key = 'turns';
  protected $turnsType = Turn::class;
  protected $turnsDataType = 'array';

  
  public function setTurns($turns)
  {
    $this->turns = $turns;
  }
  
  public function getTurns()
  {
    return $this->turns;
  }
}


class_alias(MultiSpeakerMarkup::class, 'Google_Service_Texttospeech_MultiSpeakerMarkup');
