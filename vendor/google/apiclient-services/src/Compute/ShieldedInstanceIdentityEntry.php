<?php


namespace Google\Service\Compute;

class ShieldedInstanceIdentityEntry extends \Google\Model
{
  
  public $ekCert;
  
  public $ekPub;

  
  public function setEkCert($ekCert)
  {
    $this->ekCert = $ekCert;
  }
  
  public function getEkCert()
  {
    return $this->ekCert;
  }
  
  public function setEkPub($ekPub)
  {
    $this->ekPub = $ekPub;
  }
  
  public function getEkPub()
  {
    return $this->ekPub;
  }
}


class_alias(ShieldedInstanceIdentityEntry::class, 'Google_Service_Compute_ShieldedInstanceIdentityEntry');
