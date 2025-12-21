<?php


namespace Google\Service\Speech;

class TranscriptOutputConfig extends \Google\Model
{
  
  public $gcsUri;

  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
}


class_alias(TranscriptOutputConfig::class, 'Google_Service_Speech_TranscriptOutputConfig');
