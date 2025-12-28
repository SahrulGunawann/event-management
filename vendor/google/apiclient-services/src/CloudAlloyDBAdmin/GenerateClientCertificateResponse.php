<?php


namespace Google\Service\CloudAlloyDBAdmin;

class GenerateClientCertificateResponse extends \Google\Collection
{
  protected $collection_key = 'pemCertificateChain';
  
  public $caCert;
  
  public $pemCertificateChain;

  
  public function setCaCert($caCert)
  {
    $this->caCert = $caCert;
  }
  
  public function getCaCert()
  {
    return $this->caCert;
  }
  
  public function setPemCertificateChain($pemCertificateChain)
  {
    $this->pemCertificateChain = $pemCertificateChain;
  }
  
  public function getPemCertificateChain()
  {
    return $this->pemCertificateChain;
  }
}


class_alias(GenerateClientCertificateResponse::class, 'Google_Service_CloudAlloyDBAdmin_GenerateClientCertificateResponse');
