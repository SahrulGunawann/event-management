<?php


namespace Google\Service\Texttospeech;

class MultispeakerPrebuiltVoice extends \Google\Model
{
  
  public $speakerAlias;
  
  public $speakerId;

  
  public function setSpeakerAlias($speakerAlias)
  {
    $this->speakerAlias = $speakerAlias;
  }
  
  public function getSpeakerAlias()
  {
    return $this->speakerAlias;
  }
  
  public function setSpeakerId($speakerId)
  {
    $this->speakerId = $speakerId;
  }
  
  public function getSpeakerId()
  {
    return $this->speakerId;
  }
}


class_alias(MultispeakerPrebuiltVoice::class, 'Google_Service_Texttospeech_MultispeakerPrebuiltVoice');
