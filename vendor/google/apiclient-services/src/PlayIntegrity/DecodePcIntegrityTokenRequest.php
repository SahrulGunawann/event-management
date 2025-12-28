<?php


namespace Google\Service\PlayIntegrity;

class DecodePcIntegrityTokenRequest extends \Google\Model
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


class_alias(DecodePcIntegrityTokenRequest::class, 'Google_Service_PlayIntegrity_DecodePcIntegrityTokenRequest');
