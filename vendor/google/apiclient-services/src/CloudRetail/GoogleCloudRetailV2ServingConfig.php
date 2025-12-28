<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ServingConfig extends \Google\Collection
{
  
  public const DIVERSITY_TYPE_DIVERSITY_TYPE_UNSPECIFIED = 'DIVERSITY_TYPE_UNSPECIFIED';
  
  public const DIVERSITY_TYPE_RULE_BASED_DIVERSITY = 'RULE_BASED_DIVERSITY';
  
  public const DIVERSITY_TYPE_DATA_DRIVEN_DIVERSITY = 'DATA_DRIVEN_DIVERSITY';
  protected $collection_key = 'twowaySynonymsControlIds';
  
  public $boostControlIds;
  
  public $displayName;
  
  public $diversityLevel;
  
  public $diversityType;
  
  public $doNotAssociateControlIds;
  protected $dynamicFacetSpecType = GoogleCloudRetailV2SearchRequestDynamicFacetSpec::class;
  protected $dynamicFacetSpecDataType = '';
  
  public $enableCategoryFilterLevel;
  
  public $facetControlIds;
  
  public $filterControlIds;
  
  public $ignoreControlIds;
  
  public $ignoreRecsDenylist;
  
  public $modelId;
  
  public $name;
  
  public $onewaySynonymsControlIds;
  protected $personalizationSpecType = GoogleCloudRetailV2SearchRequestPersonalizationSpec::class;
  protected $personalizationSpecDataType = '';
  
  public $priceRerankingLevel;
  
  public $redirectControlIds;
  
  public $replacementControlIds;
  
  public $solutionTypes;
  
  public $twowaySynonymsControlIds;

  
  public function setBoostControlIds($boostControlIds)
  {
    $this->boostControlIds = $boostControlIds;
  }
  
  public function getBoostControlIds()
  {
    return $this->boostControlIds;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDiversityLevel($diversityLevel)
  {
    $this->diversityLevel = $diversityLevel;
  }
  
  public function getDiversityLevel()
  {
    return $this->diversityLevel;
  }
  
  public function setDiversityType($diversityType)
  {
    $this->diversityType = $diversityType;
  }
  
  public function getDiversityType()
  {
    return $this->diversityType;
  }
  
  public function setDoNotAssociateControlIds($doNotAssociateControlIds)
  {
    $this->doNotAssociateControlIds = $doNotAssociateControlIds;
  }
  
  public function getDoNotAssociateControlIds()
  {
    return $this->doNotAssociateControlIds;
  }
  
  public function setDynamicFacetSpec(GoogleCloudRetailV2SearchRequestDynamicFacetSpec $dynamicFacetSpec)
  {
    $this->dynamicFacetSpec = $dynamicFacetSpec;
  }
  
  public function getDynamicFacetSpec()
  {
    return $this->dynamicFacetSpec;
  }
  
  public function setEnableCategoryFilterLevel($enableCategoryFilterLevel)
  {
    $this->enableCategoryFilterLevel = $enableCategoryFilterLevel;
  }
  
  public function getEnableCategoryFilterLevel()
  {
    return $this->enableCategoryFilterLevel;
  }
  
  public function setFacetControlIds($facetControlIds)
  {
    $this->facetControlIds = $facetControlIds;
  }
  
  public function getFacetControlIds()
  {
    return $this->facetControlIds;
  }
  
  public function setFilterControlIds($filterControlIds)
  {
    $this->filterControlIds = $filterControlIds;
  }
  
  public function getFilterControlIds()
  {
    return $this->filterControlIds;
  }
  
  public function setIgnoreControlIds($ignoreControlIds)
  {
    $this->ignoreControlIds = $ignoreControlIds;
  }
  
  public function getIgnoreControlIds()
  {
    return $this->ignoreControlIds;
  }
  
  public function setIgnoreRecsDenylist($ignoreRecsDenylist)
  {
    $this->ignoreRecsDenylist = $ignoreRecsDenylist;
  }
  
  public function getIgnoreRecsDenylist()
  {
    return $this->ignoreRecsDenylist;
  }
  
  public function setModelId($modelId)
  {
    $this->modelId = $modelId;
  }
  
  public function getModelId()
  {
    return $this->modelId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOnewaySynonymsControlIds($onewaySynonymsControlIds)
  {
    $this->onewaySynonymsControlIds = $onewaySynonymsControlIds;
  }
  
  public function getOnewaySynonymsControlIds()
  {
    return $this->onewaySynonymsControlIds;
  }
  
  public function setPersonalizationSpec(GoogleCloudRetailV2SearchRequestPersonalizationSpec $personalizationSpec)
  {
    $this->personalizationSpec = $personalizationSpec;
  }
  
  public function getPersonalizationSpec()
  {
    return $this->personalizationSpec;
  }
  
  public function setPriceRerankingLevel($priceRerankingLevel)
  {
    $this->priceRerankingLevel = $priceRerankingLevel;
  }
  
  public function getPriceRerankingLevel()
  {
    return $this->priceRerankingLevel;
  }
  
  public function setRedirectControlIds($redirectControlIds)
  {
    $this->redirectControlIds = $redirectControlIds;
  }
  
  public function getRedirectControlIds()
  {
    return $this->redirectControlIds;
  }
  
  public function setReplacementControlIds($replacementControlIds)
  {
    $this->replacementControlIds = $replacementControlIds;
  }
  
  public function getReplacementControlIds()
  {
    return $this->replacementControlIds;
  }
  
  public function setSolutionTypes($solutionTypes)
  {
    $this->solutionTypes = $solutionTypes;
  }
  
  public function getSolutionTypes()
  {
    return $this->solutionTypes;
  }
  
  public function setTwowaySynonymsControlIds($twowaySynonymsControlIds)
  {
    $this->twowaySynonymsControlIds = $twowaySynonymsControlIds;
  }
  
  public function getTwowaySynonymsControlIds()
  {
    return $this->twowaySynonymsControlIds;
  }
}


class_alias(GoogleCloudRetailV2ServingConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ServingConfig');
