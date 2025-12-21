<?php


namespace Google\Service\ServiceConsumerManagement;

class DotnetSettings extends \Google\Collection
{
  protected $collection_key = 'ignoredResources';
  protected $commonType = CommonLanguageSettings::class;
  protected $commonDataType = '';
  
  public $forcedNamespaceAliases;
  
  public $handwrittenSignatures;
  
  public $ignoredResources;
  
  public $renamedResources;
  
  public $renamedServices;

  
  public function setCommon(CommonLanguageSettings $common)
  {
    $this->common = $common;
  }
  
  public function getCommon()
  {
    return $this->common;
  }
  
  public function setForcedNamespaceAliases($forcedNamespaceAliases)
  {
    $this->forcedNamespaceAliases = $forcedNamespaceAliases;
  }
  
  public function getForcedNamespaceAliases()
  {
    return $this->forcedNamespaceAliases;
  }
  
  public function setHandwrittenSignatures($handwrittenSignatures)
  {
    $this->handwrittenSignatures = $handwrittenSignatures;
  }
  
  public function getHandwrittenSignatures()
  {
    return $this->handwrittenSignatures;
  }
  
  public function setIgnoredResources($ignoredResources)
  {
    $this->ignoredResources = $ignoredResources;
  }
  
  public function getIgnoredResources()
  {
    return $this->ignoredResources;
  }
  
  public function setRenamedResources($renamedResources)
  {
    $this->renamedResources = $renamedResources;
  }
  
  public function getRenamedResources()
  {
    return $this->renamedResources;
  }
  
  public function setRenamedServices($renamedServices)
  {
    $this->renamedServices = $renamedServices;
  }
  
  public function getRenamedServices()
  {
    return $this->renamedServices;
  }
}


class_alias(DotnetSettings::class, 'Google_Service_ServiceConsumerManagement_DotnetSettings');
