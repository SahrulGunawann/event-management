<?php


namespace Google\Service\PlayIntegrity;

class DecodePcIntegrityTokenResponse extends \Google\Model
{
  protected $tokenPayloadExternalType = PcTokenPayloadExternal::class;
  protected $tokenPayloadExternalDataType = '';

  
  public function setTokenPayloadExternal(PcTokenPayloadExternal $tokenPayloadExternal)
  {
    $this->tokenPayloadExternal = $tokenPayloadExternal;
  }
  
  public function getTokenPayloadExternal()
  {
    return $this->tokenPayloadExternal;
  }
}


class_alias(DecodePcIntegrityTokenResponse::class, 'Google_Service_PlayIntegrity_DecodePcIntegrityTokenResponse');
