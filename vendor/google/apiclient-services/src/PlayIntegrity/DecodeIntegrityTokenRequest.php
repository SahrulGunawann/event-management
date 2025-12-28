<?php


namespace Google\Service\PlayIntegrity;

class DecodeIntegrityTokenRequest extends \Google\Model
{
  
  public $integrityToken;

  
  public function setIntegrityToken($integrityToken)
  {
    $this->integrityToken = $integrityToken;
  }
  
  public function getIntegrityToken()
  {
    return $this->integrityToken;
  }
}


class_alias(DecodeIntegrityTokenRequest::class, 'Google_Service_PlayIntegrity_DecodeIntegrityTokenRequest');
