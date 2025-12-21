<?php


namespace Google\Service\Kmsinventory;

class GoogleCloudKmsV1KeyOperationAttestation extends \Google\Model
{
  
  public const FORMAT_ATTESTATION_FORMAT_UNSPECIFIED = 'ATTESTATION_FORMAT_UNSPECIFIED';
  
  public const FORMAT_CAVIUM_V1_COMPRESSED = 'CAVIUM_V1_COMPRESSED';
  
  public const FORMAT_CAVIUM_V2_COMPRESSED = 'CAVIUM_V2_COMPRESSED';
  protected $certChainsType = GoogleCloudKmsV1KeyOperationAttestationCertificateChains::class;
  protected $certChainsDataType = '';
  
  public $content;
  
  public $format;

  
  public function setCertChains(GoogleCloudKmsV1KeyOperationAttestationCertificateChains $certChains)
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


class_alias(GoogleCloudKmsV1KeyOperationAttestation::class, 'Google_Service_Kmsinventory_GoogleCloudKmsV1KeyOperationAttestation');
