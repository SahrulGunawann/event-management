<?php


namespace Google\Service\Compute;

class BackendServiceTlsSettings extends \Google\Collection
{
  protected $collection_key = 'subjectAltNames';
  
  public $authenticationConfig;
  
  public $sni;
  protected $subjectAltNamesType = BackendServiceTlsSettingsSubjectAltName::class;
  protected $subjectAltNamesDataType = 'array';

  
  public function setAuthenticationConfig($authenticationConfig)
  {
    $this->authenticationConfig = $authenticationConfig;
  }
  
  public function getAuthenticationConfig()
  {
    return $this->authenticationConfig;
  }
  
  public function setSni($sni)
  {
    $this->sni = $sni;
  }
  
  public function getSni()
  {
    return $this->sni;
  }
  
  public function setSubjectAltNames($subjectAltNames)
  {
    $this->subjectAltNames = $subjectAltNames;
  }
  
  public function getSubjectAltNames()
  {
    return $this->subjectAltNames;
  }
}


class_alias(BackendServiceTlsSettings::class, 'Google_Service_Compute_BackendServiceTlsSettings');
