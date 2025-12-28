<?php


namespace Google\Service\Dataproc;

class KerberosConfig extends \Google\Model
{
  
  public $crossRealmTrustAdminServer;
  
  public $crossRealmTrustKdc;
  
  public $crossRealmTrustRealm;
  
  public $crossRealmTrustSharedPasswordUri;
  
  public $enableKerberos;
  
  public $kdcDbKeyUri;
  
  public $keyPasswordUri;
  
  public $keystorePasswordUri;
  
  public $keystoreUri;
  
  public $kmsKeyUri;
  
  public $realm;
  
  public $rootPrincipalPasswordUri;
  
  public $tgtLifetimeHours;
  
  public $truststorePasswordUri;
  
  public $truststoreUri;

  
  public function setCrossRealmTrustAdminServer($crossRealmTrustAdminServer)
  {
    $this->crossRealmTrustAdminServer = $crossRealmTrustAdminServer;
  }
  
  public function getCrossRealmTrustAdminServer()
  {
    return $this->crossRealmTrustAdminServer;
  }
  
  public function setCrossRealmTrustKdc($crossRealmTrustKdc)
  {
    $this->crossRealmTrustKdc = $crossRealmTrustKdc;
  }
  
  public function getCrossRealmTrustKdc()
  {
    return $this->crossRealmTrustKdc;
  }
  
  public function setCrossRealmTrustRealm($crossRealmTrustRealm)
  {
    $this->crossRealmTrustRealm = $crossRealmTrustRealm;
  }
  
  public function getCrossRealmTrustRealm()
  {
    return $this->crossRealmTrustRealm;
  }
  
  public function setCrossRealmTrustSharedPasswordUri($crossRealmTrustSharedPasswordUri)
  {
    $this->crossRealmTrustSharedPasswordUri = $crossRealmTrustSharedPasswordUri;
  }
  
  public function getCrossRealmTrustSharedPasswordUri()
  {
    return $this->crossRealmTrustSharedPasswordUri;
  }
  
  public function setEnableKerberos($enableKerberos)
  {
    $this->enableKerberos = $enableKerberos;
  }
  
  public function getEnableKerberos()
  {
    return $this->enableKerberos;
  }
  
  public function setKdcDbKeyUri($kdcDbKeyUri)
  {
    $this->kdcDbKeyUri = $kdcDbKeyUri;
  }
  
  public function getKdcDbKeyUri()
  {
    return $this->kdcDbKeyUri;
  }
  
  public function setKeyPasswordUri($keyPasswordUri)
  {
    $this->keyPasswordUri = $keyPasswordUri;
  }
  
  public function getKeyPasswordUri()
  {
    return $this->keyPasswordUri;
  }
  
  public function setKeystorePasswordUri($keystorePasswordUri)
  {
    $this->keystorePasswordUri = $keystorePasswordUri;
  }
  
  public function getKeystorePasswordUri()
  {
    return $this->keystorePasswordUri;
  }
  
  public function setKeystoreUri($keystoreUri)
  {
    $this->keystoreUri = $keystoreUri;
  }
  
  public function getKeystoreUri()
  {
    return $this->keystoreUri;
  }
  
  public function setKmsKeyUri($kmsKeyUri)
  {
    $this->kmsKeyUri = $kmsKeyUri;
  }
  
  public function getKmsKeyUri()
  {
    return $this->kmsKeyUri;
  }
  
  public function setRealm($realm)
  {
    $this->realm = $realm;
  }
  
  public function getRealm()
  {
    return $this->realm;
  }
  
  public function setRootPrincipalPasswordUri($rootPrincipalPasswordUri)
  {
    $this->rootPrincipalPasswordUri = $rootPrincipalPasswordUri;
  }
  
  public function getRootPrincipalPasswordUri()
  {
    return $this->rootPrincipalPasswordUri;
  }
  
  public function setTgtLifetimeHours($tgtLifetimeHours)
  {
    $this->tgtLifetimeHours = $tgtLifetimeHours;
  }
  
  public function getTgtLifetimeHours()
  {
    return $this->tgtLifetimeHours;
  }
  
  public function setTruststorePasswordUri($truststorePasswordUri)
  {
    $this->truststorePasswordUri = $truststorePasswordUri;
  }
  
  public function getTruststorePasswordUri()
  {
    return $this->truststorePasswordUri;
  }
  
  public function setTruststoreUri($truststoreUri)
  {
    $this->truststoreUri = $truststoreUri;
  }
  
  public function getTruststoreUri()
  {
    return $this->truststoreUri;
  }
}


class_alias(KerberosConfig::class, 'Google_Service_Dataproc_KerberosConfig');
