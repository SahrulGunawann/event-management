<?php


namespace Google\Service\CertificateManager;

class TrustStore extends \Google\Collection
{
  protected $collection_key = 'trustAnchors';
  protected $intermediateCasType = IntermediateCA::class;
  protected $intermediateCasDataType = 'array';
  protected $trustAnchorsType = TrustAnchor::class;
  protected $trustAnchorsDataType = 'array';

  
  public function setIntermediateCas($intermediateCas)
  {
    $this->intermediateCas = $intermediateCas;
  }
  
  public function getIntermediateCas()
  {
    return $this->intermediateCas;
  }
  
  public function setTrustAnchors($trustAnchors)
  {
    $this->trustAnchors = $trustAnchors;
  }
  
  public function getTrustAnchors()
  {
    return $this->trustAnchors;
  }
}


class_alias(TrustStore::class, 'Google_Service_CertificateManager_TrustStore');
