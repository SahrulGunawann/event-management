<?php


namespace Google\Service\DataprocMetastore;

class KerberosConfig extends \Google\Model
{
  protected $keytabType = Secret::class;
  protected $keytabDataType = '';
  
  public $krb5ConfigGcsUri;
  
  public $principal;

  
  public function setKeytab(Secret $keytab)
  {
    $this->keytab = $keytab;
  }
  
  public function getKeytab()
  {
    return $this->keytab;
  }
  
  public function setKrb5ConfigGcsUri($krb5ConfigGcsUri)
  {
    $this->krb5ConfigGcsUri = $krb5ConfigGcsUri;
  }
  
  public function getKrb5ConfigGcsUri()
  {
    return $this->krb5ConfigGcsUri;
  }
  
  public function setPrincipal($principal)
  {
    $this->principal = $principal;
  }
  
  public function getPrincipal()
  {
    return $this->principal;
  }
}


class_alias(KerberosConfig::class, 'Google_Service_DataprocMetastore_KerberosConfig');
