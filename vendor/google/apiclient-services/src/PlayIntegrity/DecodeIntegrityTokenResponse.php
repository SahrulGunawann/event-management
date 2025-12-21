<?php


namespace Google\Service\PlayIntegrity;

class DecodeIntegrityTokenResponse extends \Google\Model
{
  protected $tokenPayloadExternalType = TokenPayloadExternal::class;
  protected $tokenPayloadExternalDataType = '';

  
  public function setTokenPayloadExternal(TokenPayloadExternal $tokenPayloadExternal)
  {
    $this->tokenPayloadExternal = $tokenPayloadExternal;
  }
  
  public function getTokenPayloadExternal()
  {
    return $this->tokenPayloadExternal;
  }
}


class_alias(DecodeIntegrityTokenResponse::class, 'Google_Service_PlayIntegrity_DecodeIntegrityTokenResponse');
