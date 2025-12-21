<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CryptoKey extends \Google\Model
{
  protected $kmsWrappedType = GooglePrivacyDlpV2KmsWrappedCryptoKey::class;
  protected $kmsWrappedDataType = '';
  protected $transientType = GooglePrivacyDlpV2TransientCryptoKey::class;
  protected $transientDataType = '';
  protected $unwrappedType = GooglePrivacyDlpV2UnwrappedCryptoKey::class;
  protected $unwrappedDataType = '';

  
  public function setKmsWrapped(GooglePrivacyDlpV2KmsWrappedCryptoKey $kmsWrapped)
  {
    $this->kmsWrapped = $kmsWrapped;
  }
  
  public function getKmsWrapped()
  {
    return $this->kmsWrapped;
  }
  
  public function setTransient(GooglePrivacyDlpV2TransientCryptoKey $transient)
  {
    $this->transient = $transient;
  }
  
  public function getTransient()
  {
    return $this->transient;
  }
  
  public function setUnwrapped(GooglePrivacyDlpV2UnwrappedCryptoKey $unwrapped)
  {
    $this->unwrapped = $unwrapped;
  }
  
  public function getUnwrapped()
  {
    return $this->unwrapped;
  }
}


class_alias(GooglePrivacyDlpV2CryptoKey::class, 'Google_Service_DLP_GooglePrivacyDlpV2CryptoKey');
