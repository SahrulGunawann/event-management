<?php


namespace Google\Service\Kmsinventory;

class GoogleCloudKmsV1KeyOperationAttestationCertificateChains extends \Google\Collection
{
  protected $collection_key = 'googlePartitionCerts';
  
  public $caviumCerts;
  
  public $googleCardCerts;
  
  public $googlePartitionCerts;

  
  public function setCaviumCerts($caviumCerts)
  {
    $this->caviumCerts = $caviumCerts;
  }
  
  public function getCaviumCerts()
  {
    return $this->caviumCerts;
  }
  
  public function setGoogleCardCerts($googleCardCerts)
  {
    $this->googleCardCerts = $googleCardCerts;
  }
  
  public function getGoogleCardCerts()
  {
    return $this->googleCardCerts;
  }
  
  public function setGooglePartitionCerts($googlePartitionCerts)
  {
    $this->googlePartitionCerts = $googlePartitionCerts;
  }
  
  public function getGooglePartitionCerts()
  {
    return $this->googlePartitionCerts;
  }
}


class_alias(GoogleCloudKmsV1KeyOperationAttestationCertificateChains::class, 'Google_Service_Kmsinventory_GoogleCloudKmsV1KeyOperationAttestationCertificateChains');
