<?php


namespace Google\Service\CloudRedis;

class CertificateAuthority extends \Google\Model
{
  protected $managedServerCaType = ManagedCertificateAuthority::class;
  protected $managedServerCaDataType = '';
  
  public $name;

  
  public function setManagedServerCa(ManagedCertificateAuthority $managedServerCa)
  {
    $this->managedServerCa = $managedServerCa;
  }
  
  public function getManagedServerCa()
  {
    return $this->managedServerCa;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(CertificateAuthority::class, 'Google_Service_CloudRedis_CertificateAuthority');
