<?php


namespace Google\Service\CertificateAuthorityService;

class PublishingOptions extends \Google\Model
{
  
  public const ENCODING_FORMAT_ENCODING_FORMAT_UNSPECIFIED = 'ENCODING_FORMAT_UNSPECIFIED';
  
  public const ENCODING_FORMAT_PEM = 'PEM';
  
  public const ENCODING_FORMAT_DER = 'DER';
  
  public $encodingFormat;
  
  public $publishCaCert;
  
  public $publishCrl;

  
  public function setEncodingFormat($encodingFormat)
  {
    $this->encodingFormat = $encodingFormat;
  }
  
  public function getEncodingFormat()
  {
    return $this->encodingFormat;
  }
  
  public function setPublishCaCert($publishCaCert)
  {
    $this->publishCaCert = $publishCaCert;
  }
  
  public function getPublishCaCert()
  {
    return $this->publishCaCert;
  }
  
  public function setPublishCrl($publishCrl)
  {
    $this->publishCrl = $publishCrl;
  }
  
  public function getPublishCrl()
  {
    return $this->publishCrl;
  }
}


class_alias(PublishingOptions::class, 'Google_Service_CertificateAuthorityService_PublishingOptions');
