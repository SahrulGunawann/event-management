<?php


namespace Google\Service\Texttospeech;

class VoiceCloneParams extends \Google\Model
{
  
  public $voiceCloningKey;

  
  public function setVoiceCloningKey($voiceCloningKey)
  {
    $this->voiceCloningKey = $voiceCloningKey;
  }
  
  public function getVoiceCloningKey()
  {
    return $this->voiceCloningKey;
  }
}


class_alias(VoiceCloneParams::class, 'Google_Service_Texttospeech_VoiceCloneParams');
