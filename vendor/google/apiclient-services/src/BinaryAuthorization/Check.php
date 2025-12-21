<?php


namespace Google\Service\BinaryAuthorization;

class Check extends \Google\Model
{
  
  public $alwaysDeny;
  
  public $displayName;
  protected $imageAllowlistType = ImageAllowlist::class;
  protected $imageAllowlistDataType = '';
  protected $imageFreshnessCheckType = ImageFreshnessCheck::class;
  protected $imageFreshnessCheckDataType = '';
  protected $sigstoreSignatureCheckType = SigstoreSignatureCheck::class;
  protected $sigstoreSignatureCheckDataType = '';
  protected $simpleSigningAttestationCheckType = SimpleSigningAttestationCheck::class;
  protected $simpleSigningAttestationCheckDataType = '';
  protected $slsaCheckType = SlsaCheck::class;
  protected $slsaCheckDataType = '';
  protected $trustedDirectoryCheckType = TrustedDirectoryCheck::class;
  protected $trustedDirectoryCheckDataType = '';
  protected $vulnerabilityCheckType = VulnerabilityCheck::class;
  protected $vulnerabilityCheckDataType = '';

  
  public function setAlwaysDeny($alwaysDeny)
  {
    $this->alwaysDeny = $alwaysDeny;
  }
  
  public function getAlwaysDeny()
  {
    return $this->alwaysDeny;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setImageAllowlist(ImageAllowlist $imageAllowlist)
  {
    $this->imageAllowlist = $imageAllowlist;
  }
  
  public function getImageAllowlist()
  {
    return $this->imageAllowlist;
  }
  
  public function setImageFreshnessCheck(ImageFreshnessCheck $imageFreshnessCheck)
  {
    $this->imageFreshnessCheck = $imageFreshnessCheck;
  }
  
  public function getImageFreshnessCheck()
  {
    return $this->imageFreshnessCheck;
  }
  
  public function setSigstoreSignatureCheck(SigstoreSignatureCheck $sigstoreSignatureCheck)
  {
    $this->sigstoreSignatureCheck = $sigstoreSignatureCheck;
  }
  
  public function getSigstoreSignatureCheck()
  {
    return $this->sigstoreSignatureCheck;
  }
  
  public function setSimpleSigningAttestationCheck(SimpleSigningAttestationCheck $simpleSigningAttestationCheck)
  {
    $this->simpleSigningAttestationCheck = $simpleSigningAttestationCheck;
  }
  
  public function getSimpleSigningAttestationCheck()
  {
    return $this->simpleSigningAttestationCheck;
  }
  
  public function setSlsaCheck(SlsaCheck $slsaCheck)
  {
    $this->slsaCheck = $slsaCheck;
  }
  
  public function getSlsaCheck()
  {
    return $this->slsaCheck;
  }
  
  public function setTrustedDirectoryCheck(TrustedDirectoryCheck $trustedDirectoryCheck)
  {
    $this->trustedDirectoryCheck = $trustedDirectoryCheck;
  }
  
  public function getTrustedDirectoryCheck()
  {
    return $this->trustedDirectoryCheck;
  }
  
  public function setVulnerabilityCheck(VulnerabilityCheck $vulnerabilityCheck)
  {
    $this->vulnerabilityCheck = $vulnerabilityCheck;
  }
  
  public function getVulnerabilityCheck()
  {
    return $this->vulnerabilityCheck;
  }
}


class_alias(Check::class, 'Google_Service_BinaryAuthorization_Check');
