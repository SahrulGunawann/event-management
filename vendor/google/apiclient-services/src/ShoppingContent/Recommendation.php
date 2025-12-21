<?php


namespace Google\Service\ShoppingContent;

class Recommendation extends \Google\Collection
{
  protected $collection_key = 'creative';
  protected $additionalCallToActionType = RecommendationCallToAction::class;
  protected $additionalCallToActionDataType = 'array';
  protected $additionalDescriptionsType = RecommendationDescription::class;
  protected $additionalDescriptionsDataType = 'array';
  protected $creativeType = RecommendationCreative::class;
  protected $creativeDataType = 'array';
  protected $defaultCallToActionType = RecommendationCallToAction::class;
  protected $defaultCallToActionDataType = '';
  
  public $defaultDescription;
  
  public $numericalImpact;
  
  public $paid;
  
  public $recommendationName;
  
  public $subType;
  
  public $title;
  
  public $type;

  
  public function setAdditionalCallToAction($additionalCallToAction)
  {
    $this->additionalCallToAction = $additionalCallToAction;
  }
  
  public function getAdditionalCallToAction()
  {
    return $this->additionalCallToAction;
  }
  
  public function setAdditionalDescriptions($additionalDescriptions)
  {
    $this->additionalDescriptions = $additionalDescriptions;
  }
  
  public function getAdditionalDescriptions()
  {
    return $this->additionalDescriptions;
  }
  
  public function setCreative($creative)
  {
    $this->creative = $creative;
  }
  
  public function getCreative()
  {
    return $this->creative;
  }
  
  public function setDefaultCallToAction(RecommendationCallToAction $defaultCallToAction)
  {
    $this->defaultCallToAction = $defaultCallToAction;
  }
  
  public function getDefaultCallToAction()
  {
    return $this->defaultCallToAction;
  }
  
  public function setDefaultDescription($defaultDescription)
  {
    $this->defaultDescription = $defaultDescription;
  }
  
  public function getDefaultDescription()
  {
    return $this->defaultDescription;
  }
  
  public function setNumericalImpact($numericalImpact)
  {
    $this->numericalImpact = $numericalImpact;
  }
  
  public function getNumericalImpact()
  {
    return $this->numericalImpact;
  }
  
  public function setPaid($paid)
  {
    $this->paid = $paid;
  }
  
  public function getPaid()
  {
    return $this->paid;
  }
  
  public function setRecommendationName($recommendationName)
  {
    $this->recommendationName = $recommendationName;
  }
  
  public function getRecommendationName()
  {
    return $this->recommendationName;
  }
  
  public function setSubType($subType)
  {
    $this->subType = $subType;
  }
  
  public function getSubType()
  {
    return $this->subType;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Recommendation::class, 'Google_Service_ShoppingContent_Recommendation');
