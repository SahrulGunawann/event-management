<?php


namespace Google\Service\Compute;

class LicenseResourceCommitment extends \Google\Model
{
  
  public $amount;
  
  public $coresPerLicense;
  
  public $license;

  
  public function setAmount($amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setCoresPerLicense($coresPerLicense)
  {
    $this->coresPerLicense = $coresPerLicense;
  }
  
  public function getCoresPerLicense()
  {
    return $this->coresPerLicense;
  }
  
  public function setLicense($license)
  {
    $this->license = $license;
  }
  
  public function getLicense()
  {
    return $this->license;
  }
}


class_alias(LicenseResourceCommitment::class, 'Google_Service_Compute_LicenseResourceCommitment');
