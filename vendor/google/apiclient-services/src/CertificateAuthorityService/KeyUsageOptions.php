<?php


namespace Google\Service\CertificateAuthorityService;

class KeyUsageOptions extends \Google\Model
{
  
  public $certSign;
  
  public $contentCommitment;
  
  public $crlSign;
  
  public $dataEncipherment;
  
  public $decipherOnly;
  
  public $digitalSignature;
  
  public $encipherOnly;
  
  public $keyAgreement;
  
  public $keyEncipherment;

  
  public function setCertSign($certSign)
  {
    $this->certSign = $certSign;
  }
  
  public function getCertSign()
  {
    return $this->certSign;
  }
  
  public function setContentCommitment($contentCommitment)
  {
    $this->contentCommitment = $contentCommitment;
  }
  
  public function getContentCommitment()
  {
    return $this->contentCommitment;
  }
  
  public function setCrlSign($crlSign)
  {
    $this->crlSign = $crlSign;
  }
  
  public function getCrlSign()
  {
    return $this->crlSign;
  }
  
  public function setDataEncipherment($dataEncipherment)
  {
    $this->dataEncipherment = $dataEncipherment;
  }
  
  public function getDataEncipherment()
  {
    return $this->dataEncipherment;
  }
  
  public function setDecipherOnly($decipherOnly)
  {
    $this->decipherOnly = $decipherOnly;
  }
  
  public function getDecipherOnly()
  {
    return $this->decipherOnly;
  }
  
  public function setDigitalSignature($digitalSignature)
  {
    $this->digitalSignature = $digitalSignature;
  }
  
  public function getDigitalSignature()
  {
    return $this->digitalSignature;
  }
  
  public function setEncipherOnly($encipherOnly)
  {
    $this->encipherOnly = $encipherOnly;
  }
  
  public function getEncipherOnly()
  {
    return $this->encipherOnly;
  }
  
  public function setKeyAgreement($keyAgreement)
  {
    $this->keyAgreement = $keyAgreement;
  }
  
  public function getKeyAgreement()
  {
    return $this->keyAgreement;
  }
  
  public function setKeyEncipherment($keyEncipherment)
  {
    $this->keyEncipherment = $keyEncipherment;
  }
  
  public function getKeyEncipherment()
  {
    return $this->keyEncipherment;
  }
}


class_alias(KeyUsageOptions::class, 'Google_Service_CertificateAuthorityService_KeyUsageOptions');
