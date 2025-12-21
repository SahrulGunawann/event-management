<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaControl extends \Google\Collection
{
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_UNSPECIFIED = 'SOLUTION_TYPE_UNSPECIFIED';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_RECOMMENDATION = 'SOLUTION_TYPE_RECOMMENDATION';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_SEARCH = 'SOLUTION_TYPE_SEARCH';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_CHAT = 'SOLUTION_TYPE_CHAT';
  
  public const SOLUTION_TYPE_SOLUTION_TYPE_GENERATIVE_CHAT = 'SOLUTION_TYPE_GENERATIVE_CHAT';
  protected $collection_key = 'useCases';
  
  public $associatedServingConfigIds;
  protected $boostActionType = GoogleCloudDiscoveryengineV1alphaControlBoostAction::class;
  protected $boostActionDataType = '';
  protected $conditionsType = GoogleCloudDiscoveryengineV1alphaCondition::class;
  protected $conditionsDataType = 'array';
  
  public $displayName;
  protected $filterActionType = GoogleCloudDiscoveryengineV1alphaControlFilterAction::class;
  protected $filterActionDataType = '';
  
  public $name;
  protected $promoteActionType = GoogleCloudDiscoveryengineV1alphaControlPromoteAction::class;
  protected $promoteActionDataType = '';
  protected $redirectActionType = GoogleCloudDiscoveryengineV1alphaControlRedirectAction::class;
  protected $redirectActionDataType = '';
  
  public $solutionType;
  protected $synonymsActionType = GoogleCloudDiscoveryengineV1alphaControlSynonymsAction::class;
  protected $synonymsActionDataType = '';
  
  public $useCases;

  
  public function setAssociatedServingConfigIds($associatedServingConfigIds)
  {
    $this->associatedServingConfigIds = $associatedServingConfigIds;
  }
  
  public function getAssociatedServingConfigIds()
  {
    return $this->associatedServingConfigIds;
  }
  
  public function setBoostAction(GoogleCloudDiscoveryengineV1alphaControlBoostAction $boostAction)
  {
    $this->boostAction = $boostAction;
  }
  
  public function getBoostAction()
  {
    return $this->boostAction;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFilterAction(GoogleCloudDiscoveryengineV1alphaControlFilterAction $filterAction)
  {
    $this->filterAction = $filterAction;
  }
  
  public function getFilterAction()
  {
    return $this->filterAction;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPromoteAction(GoogleCloudDiscoveryengineV1alphaControlPromoteAction $promoteAction)
  {
    $this->promoteAction = $promoteAction;
  }
  
  public function getPromoteAction()
  {
    return $this->promoteAction;
  }
  
  public function setRedirectAction(GoogleCloudDiscoveryengineV1alphaControlRedirectAction $redirectAction)
  {
    $this->redirectAction = $redirectAction;
  }
  
  public function getRedirectAction()
  {
    return $this->redirectAction;
  }
  
  public function setSolutionType($solutionType)
  {
    $this->solutionType = $solutionType;
  }
  
  public function getSolutionType()
  {
    return $this->solutionType;
  }
  
  public function setSynonymsAction(GoogleCloudDiscoveryengineV1alphaControlSynonymsAction $synonymsAction)
  {
    $this->synonymsAction = $synonymsAction;
  }
  
  public function getSynonymsAction()
  {
    return $this->synonymsAction;
  }
  
  public function setUseCases($useCases)
  {
    $this->useCases = $useCases;
  }
  
  public function getUseCases()
  {
    return $this->useCases;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaControl::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaControl');
