<?php


namespace Google\Service\Dataproc;

class SecurityConfig extends \Google\Model
{
  protected $identityConfigType = IdentityConfig::class;
  protected $identityConfigDataType = '';
  protected $kerberosConfigType = KerberosConfig::class;
  protected $kerberosConfigDataType = '';

  
  public function setIdentityConfig(IdentityConfig $identityConfig)
  {
    $this->identityConfig = $identityConfig;
  }
  
  public function getIdentityConfig()
  {
    return $this->identityConfig;
  }
  
  public function setKerberosConfig(KerberosConfig $kerberosConfig)
  {
    $this->kerberosConfig = $kerberosConfig;
  }
  
  public function getKerberosConfig()
  {
    return $this->kerberosConfig;
  }
}


class_alias(SecurityConfig::class, 'Google_Service_Dataproc_SecurityConfig');
