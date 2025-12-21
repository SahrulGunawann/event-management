<?php


namespace Google\Service\Testing;

class ProvidedSoftwareCatalog extends \Google\Model
{
  
  public $androidxOrchestratorVersion;
  
  public $orchestratorVersion;

  
  public function setAndroidxOrchestratorVersion($androidxOrchestratorVersion)
  {
    $this->androidxOrchestratorVersion = $androidxOrchestratorVersion;
  }
  
  public function getAndroidxOrchestratorVersion()
  {
    return $this->androidxOrchestratorVersion;
  }
  
  public function setOrchestratorVersion($orchestratorVersion)
  {
    $this->orchestratorVersion = $orchestratorVersion;
  }
  
  public function getOrchestratorVersion()
  {
    return $this->orchestratorVersion;
  }
}


class_alias(ProvidedSoftwareCatalog::class, 'Google_Service_Testing_ProvidedSoftwareCatalog');
