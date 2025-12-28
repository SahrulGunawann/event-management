<?php


namespace Google\Service\AndroidManagement;

class ApplicationSigningKeyCert extends \Google\Model
{
  
  public $signingKeyCertFingerprintSha256;

  
  public function setSigningKeyCertFingerprintSha256($signingKeyCertFingerprintSha256)
  {
    $this->signingKeyCertFingerprintSha256 = $signingKeyCertFingerprintSha256;
  }
  
  public function getSigningKeyCertFingerprintSha256()
  {
    return $this->signingKeyCertFingerprintSha256;
  }
}


class_alias(ApplicationSigningKeyCert::class, 'Google_Service_AndroidManagement_ApplicationSigningKeyCert');
