<?php


namespace Google\Service\CloudAsset;

class Options extends \Google\Model
{
  
  public $analyzeServiceAccountImpersonation;
  
  public $expandGroups;
  
  public $expandResources;
  
  public $expandRoles;
  
  public $outputGroupEdges;
  
  public $outputResourceEdges;

  
  public function setAnalyzeServiceAccountImpersonation($analyzeServiceAccountImpersonation)
  {
    $this->analyzeServiceAccountImpersonation = $analyzeServiceAccountImpersonation;
  }
  
  public function getAnalyzeServiceAccountImpersonation()
  {
    return $this->analyzeServiceAccountImpersonation;
  }
  
  public function setExpandGroups($expandGroups)
  {
    $this->expandGroups = $expandGroups;
  }
  
  public function getExpandGroups()
  {
    return $this->expandGroups;
  }
  
  public function setExpandResources($expandResources)
  {
    $this->expandResources = $expandResources;
  }
  
  public function getExpandResources()
  {
    return $this->expandResources;
  }
  
  public function setExpandRoles($expandRoles)
  {
    $this->expandRoles = $expandRoles;
  }
  
  public function getExpandRoles()
  {
    return $this->expandRoles;
  }
  
  public function setOutputGroupEdges($outputGroupEdges)
  {
    $this->outputGroupEdges = $outputGroupEdges;
  }
  
  public function getOutputGroupEdges()
  {
    return $this->outputGroupEdges;
  }
  
  public function setOutputResourceEdges($outputResourceEdges)
  {
    $this->outputResourceEdges = $outputResourceEdges;
  }
  
  public function getOutputResourceEdges()
  {
    return $this->outputResourceEdges;
  }
}


class_alias(Options::class, 'Google_Service_CloudAsset_Options');
