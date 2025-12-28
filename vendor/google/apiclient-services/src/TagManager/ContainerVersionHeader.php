<?php


namespace Google\Service\TagManager;

class ContainerVersionHeader extends \Google\Model
{
  
  public $accountId;
  
  public $containerId;
  
  public $containerVersionId;
  
  public $deleted;
  
  public $name;
  
  public $numClients;
  
  public $numCustomTemplates;
  
  public $numGtagConfigs;
  
  public $numTags;
  
  public $numTransformations;
  
  public $numTriggers;
  
  public $numVariables;
  
  public $numZones;
  
  public $path;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setContainerId($containerId)
  {
    $this->containerId = $containerId;
  }
  
  public function getContainerId()
  {
    return $this->containerId;
  }
  
  public function setContainerVersionId($containerVersionId)
  {
    $this->containerVersionId = $containerVersionId;
  }
  
  public function getContainerVersionId()
  {
    return $this->containerVersionId;
  }
  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumClients($numClients)
  {
    $this->numClients = $numClients;
  }
  
  public function getNumClients()
  {
    return $this->numClients;
  }
  
  public function setNumCustomTemplates($numCustomTemplates)
  {
    $this->numCustomTemplates = $numCustomTemplates;
  }
  
  public function getNumCustomTemplates()
  {
    return $this->numCustomTemplates;
  }
  
  public function setNumGtagConfigs($numGtagConfigs)
  {
    $this->numGtagConfigs = $numGtagConfigs;
  }
  
  public function getNumGtagConfigs()
  {
    return $this->numGtagConfigs;
  }
  
  public function setNumTags($numTags)
  {
    $this->numTags = $numTags;
  }
  
  public function getNumTags()
  {
    return $this->numTags;
  }
  
  public function setNumTransformations($numTransformations)
  {
    $this->numTransformations = $numTransformations;
  }
  
  public function getNumTransformations()
  {
    return $this->numTransformations;
  }
  
  public function setNumTriggers($numTriggers)
  {
    $this->numTriggers = $numTriggers;
  }
  
  public function getNumTriggers()
  {
    return $this->numTriggers;
  }
  
  public function setNumVariables($numVariables)
  {
    $this->numVariables = $numVariables;
  }
  
  public function getNumVariables()
  {
    return $this->numVariables;
  }
  
  public function setNumZones($numZones)
  {
    $this->numZones = $numZones;
  }
  
  public function getNumZones()
  {
    return $this->numZones;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(ContainerVersionHeader::class, 'Google_Service_TagManager_ContainerVersionHeader');
