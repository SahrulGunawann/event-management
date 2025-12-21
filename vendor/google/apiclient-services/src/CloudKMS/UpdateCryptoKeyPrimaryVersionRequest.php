<?php


namespace Google\Service\CloudKMS;

class UpdateCryptoKeyPrimaryVersionRequest extends \Google\Model
{
  
  public $cryptoKeyVersionId;

  
  public function setCryptoKeyVersionId($cryptoKeyVersionId)
  {
    $this->cryptoKeyVersionId = $cryptoKeyVersionId;
  }
  
  public function getCryptoKeyVersionId()
  {
    return $this->cryptoKeyVersionId;
  }
}


class_alias(UpdateCryptoKeyPrimaryVersionRequest::class, 'Google_Service_CloudKMS_UpdateCryptoKeyPrimaryVersionRequest');
