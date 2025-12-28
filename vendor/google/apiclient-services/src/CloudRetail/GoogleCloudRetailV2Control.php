<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2Control extends \Google\Collection
{
  protected $collection_key = 'solutionTypes';
  
  public $associatedServingConfigIds;
  
  public $displayName;
  
  public $name;
  protected $ruleType = GoogleCloudRetailV2Rule::class;
  protected $ruleDataType = '';
  
  public $searchSolutionUseCase;
  
  public $solutionTypes;

  
  public function setAssociatedServingConfigIds($associatedServingConfigIds)
  {
    $this->associatedServingConfigIds = $associatedServingConfigIds;
  }
  
  public function getAssociatedServingConfigIds()
  {
    return $this->associatedServingConfigIds;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRule(GoogleCloudRetailV2Rule $rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
  
  public function setSearchSolutionUseCase($searchSolutionUseCase)
  {
    $this->searchSolutionUseCase = $searchSolutionUseCase;
  }
  
  public function getSearchSolutionUseCase()
  {
    return $this->searchSolutionUseCase;
  }
  
  public function setSolutionTypes($solutionTypes)
  {
    $this->solutionTypes = $solutionTypes;
  }
  
  public function getSolutionTypes()
  {
    return $this->solutionTypes;
  }
}


class_alias(GoogleCloudRetailV2Control::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2Control');
