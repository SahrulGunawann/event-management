<?php


namespace Google\Service\Transcoder;

class MpegCommonEncryption extends \Google\Model
{
  
  public $scheme;

  
  public function setScheme($scheme)
  {
    $this->scheme = $scheme;
  }
  
  public function getScheme()
  {
    return $this->scheme;
  }
}


class_alias(MpegCommonEncryption::class, 'Google_Service_Transcoder_MpegCommonEncryption');
