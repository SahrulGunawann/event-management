<?php


namespace Google\Service\CloudKMS;

class KeyOperationAttestation extends \Google\Model
{
  
  public const FORMAT_ATTESTATION_FORMAT_UNSPECIFIED = 'ATTESTATION_FORMAT_UNSPECIFIED';
  
  public const FORMAT_CAVIUM_V1_COMPRESSED = 'CAVIUM_V1_COMPRESSED';
  
  public const FORMAT_CAVIUM_V2_COMPRESSED = 'CAVIUM_V2_COMPRESSED';
  protected $certChainsType = CertificateChains::class;
  protected $certChainsDataType = '';
  
  public $content;
  
  public $format;

  
  public function setCertChains(CertificateChains $certChains)
  {
    $this->certChains = $certChains;
  }
  
  public function getCertChains()
  {
    return $this->certChains;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
}


class_alias(KeyOperationAttestation::class, 'Google_Service_CloudKMS_KeyOperationAttestation');
