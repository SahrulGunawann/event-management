<?php


namespace Google\Service\Monitoring;

class IstioCanonicalService extends \Google\Model
{
  
  public $canonicalService;
  
  public $canonicalServiceNamespace;
  
  public $meshUid;

  
  public function setCanonicalService($canonicalService)
  {
    $this->canonicalService = $canonicalService;
  }
  
  public function getCanonicalService()
  {
    return $this->canonicalService;
  }
  
  public function setCanonicalServiceNamespace($canonicalServiceNamespace)
  {
    $this->canonicalServiceNamespace = $canonicalServiceNamespace;
  }
  
  public function getCanonicalServiceNamespace()
  {
    return $this->canonicalServiceNamespace;
  }
  
  public function setMeshUid($meshUid)
  {
    $this->meshUid = $meshUid;
  }
  
  public function getMeshUid()
  {
    return $this->meshUid;
  }
}


class_alias(IstioCanonicalService::class, 'Google_Service_Monitoring_IstioCanonicalService');
