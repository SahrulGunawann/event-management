<?php


namespace Google\Service\Digitalassetlinks;

class CertificateInfo extends \Google\Model
{
  
  public $sha256Fingerprint;

  
  public function setSha256Fingerprint($sha256Fingerprint)
  {
    $this->sha256Fingerprint = $sha256Fingerprint;
  }
  
  public function getSha256Fingerprint()
  {
    return $this->sha256Fingerprint;
  }
}


class_alias(CertificateInfo::class, 'Google_Service_Digitalassetlinks_CertificateInfo');
