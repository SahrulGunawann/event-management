<?php


namespace Google\Service\CloudAsset;

class IamPolicyAnalysisQuery extends \Google\Model
{
  protected $accessSelectorType = AccessSelector::class;
  protected $accessSelectorDataType = '';
  protected $conditionContextType = ConditionContext::class;
  protected $conditionContextDataType = '';
  protected $identitySelectorType = IdentitySelector::class;
  protected $identitySelectorDataType = '';
  protected $optionsType = Options::class;
  protected $optionsDataType = '';
  protected $resourceSelectorType = ResourceSelector::class;
  protected $resourceSelectorDataType = '';
  
  public $scope;

  
  public function setAccessSelector(AccessSelector $accessSelector)
  {
    $this->accessSelector = $accessSelector;
  }
  
  public function getAccessSelector()
  {
    return $this->accessSelector;
  }
  
  public function setConditionContext(ConditionContext $conditionContext)
  {
    $this->conditionContext = $conditionContext;
  }
  
  public function getConditionContext()
  {
    return $this->conditionContext;
  }
  
  public function setIdentitySelector(IdentitySelector $identitySelector)
  {
    $this->identitySelector = $identitySelector;
  }
  
  public function getIdentitySelector()
  {
    return $this->identitySelector;
  }
  
  public function setOptions(Options $options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setResourceSelector(ResourceSelector $resourceSelector)
  {
    $this->resourceSelector = $resourceSelector;
  }
  
  public function getResourceSelector()
  {
    return $this->resourceSelector;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(IamPolicyAnalysisQuery::class, 'Google_Service_CloudAsset_IamPolicyAnalysisQuery');
