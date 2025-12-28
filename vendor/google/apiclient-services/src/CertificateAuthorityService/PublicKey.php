<?php


namespace Google\Service\CertificateAuthorityService;

class PublicKey extends \Google\Model
{
  
  public const FORMAT_KEY_FORMAT_UNSPECIFIED = 'KEY_FORMAT_UNSPECIFIED';
  
  public const FORMAT_PEM = 'PEM';
  
  public $format;
  
  public $key;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(PublicKey::class, 'Google_Service_CertificateAuthorityService_PublicKey');
