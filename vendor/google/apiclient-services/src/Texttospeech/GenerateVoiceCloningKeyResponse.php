<?php


namespace Google\Service\Texttospeech;

class GenerateVoiceCloningKeyResponse extends \Google\Model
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


class_alias(GenerateVoiceCloningKeyResponse::class, 'Google_Service_Texttospeech_GenerateVoiceCloningKeyResponse');
