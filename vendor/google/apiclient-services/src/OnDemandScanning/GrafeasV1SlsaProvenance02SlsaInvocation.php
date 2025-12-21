<?php


namespace Google\Service\OnDemandScanning;

class GrafeasV1SlsaProvenance02SlsaInvocation extends \Google\Model
{
  protected $configSourceType = GrafeasV1SlsaProvenance02SlsaConfigSource::class;
  protected $configSourceDataType = '';
  
  public $environment;
  
  public $parameters;

  
  public function setConfigSource(GrafeasV1SlsaProvenance02SlsaConfigSource $configSource)
  {
    $this->configSource = $configSource;
  }
  
  public function getConfigSource()
  {
    return $this->configSource;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GrafeasV1SlsaProvenance02SlsaInvocation::class, 'Google_Service_OnDemandScanning_GrafeasV1SlsaProvenance02SlsaInvocation');
