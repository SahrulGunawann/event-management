<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1TestCertificate extends \Google\Model
{
  
  public $hashMd5;
  
  public $hashSha1;
  
  public $hashSha256;

  
  public function setHashMd5($hashMd5)
  {
    $this->hashMd5 = $hashMd5;
  }
  
  public function getHashMd5()
  {
    return $this->hashMd5;
  }
  
  public function setHashSha1($hashSha1)
  {
    $this->hashSha1 = $hashSha1;
  }
  
  public function getHashSha1()
  {
    return $this->hashSha1;
  }
  
  public function setHashSha256($hashSha256)
  {
    $this->hashSha256 = $hashSha256;
  }
  
  public function getHashSha256()
  {
    return $this->hashSha256;
  }
}


class_alias(GoogleFirebaseAppdistroV1TestCertificate::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1TestCertificate');
