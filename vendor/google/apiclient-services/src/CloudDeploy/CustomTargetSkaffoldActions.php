<?php


namespace Google\Service\CloudDeploy;

class CustomTargetSkaffoldActions extends \Google\Collection
{
  protected $collection_key = 'includeSkaffoldModules';
  
  public $deployAction;
  protected $includeSkaffoldModulesType = SkaffoldModules::class;
  protected $includeSkaffoldModulesDataType = 'array';
  
  public $renderAction;

  
  public function setDeployAction($deployAction)
  {
    $this->deployAction = $deployAction;
  }
  
  public function getDeployAction()
  {
    return $this->deployAction;
  }
  
  public function setIncludeSkaffoldModules($includeSkaffoldModules)
  {
    $this->includeSkaffoldModules = $includeSkaffoldModules;
  }
  
  public function getIncludeSkaffoldModules()
  {
    return $this->includeSkaffoldModules;
  }
  
  public function setRenderAction($renderAction)
  {
    $this->renderAction = $renderAction;
  }
  
  public function getRenderAction()
  {
    return $this->renderAction;
  }
}


class_alias(CustomTargetSkaffoldActions::class, 'Google_Service_CloudDeploy_CustomTargetSkaffoldActions');
