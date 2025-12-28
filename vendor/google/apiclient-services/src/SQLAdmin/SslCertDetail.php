<?php


namespace Google\Service\SQLAdmin;

class SslCertDetail extends \Google\Model
{
  protected $certInfoType = SslCert::class;
  protected $certInfoDataType = '';
  
  public $certPrivateKey;

  
  public function setCertInfo(SslCert $certInfo)
  {
    $this->certInfo = $certInfo;
  }
  
  public function getCertInfo()
  {
    return $this->certInfo;
  }
  
  public function setCertPrivateKey($certPrivateKey)
  {
    $this->certPrivateKey = $certPrivateKey;
  }
  
  public function getCertPrivateKey()
  {
    return $this->certPrivateKey;
  }
}


class_alias(SslCertDetail::class, 'Google_Service_SQLAdmin_SslCertDetail');
