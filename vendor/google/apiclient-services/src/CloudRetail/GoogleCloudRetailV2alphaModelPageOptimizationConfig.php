<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaModelPageOptimizationConfig extends \Google\Collection
{
  
  public const RESTRICTION_RESTRICTION_UNSPECIFIED = 'RESTRICTION_UNSPECIFIED';
  
  public const RESTRICTION_NO_RESTRICTION = 'NO_RESTRICTION';
  
  public const RESTRICTION_UNIQUE_SERVING_CONFIG_RESTRICTION = 'UNIQUE_SERVING_CONFIG_RESTRICTION';
  
  public const RESTRICTION_UNIQUE_MODEL_RESTRICTION = 'UNIQUE_MODEL_RESTRICTION';
  
  public const RESTRICTION_UNIQUE_MODEL_TYPE_RESTRICTION = 'UNIQUE_MODEL_TYPE_RESTRICTION';
  protected $collection_key = 'panels';
  
  public $pageOptimizationEventType;
  protected $panelsType = GoogleCloudRetailV2alphaModelPageOptimizationConfigPanel::class;
  protected $panelsDataType = 'array';
  
  public $restriction;

  
  public function setPageOptimizationEventType($pageOptimizationEventType)
  {
    $this->pageOptimizationEventType = $pageOptimizationEventType;
  }
  
  public function getPageOptimizationEventType()
  {
    return $this->pageOptimizationEventType;
  }
  
  public function setPanels($panels)
  {
    $this->panels = $panels;
  }
  
  public function getPanels()
  {
    return $this->panels;
  }
  
  public function setRestriction($restriction)
  {
    $this->restriction = $restriction;
  }
  
  public function getRestriction()
  {
    return $this->restriction;
  }
}


class_alias(GoogleCloudRetailV2alphaModelPageOptimizationConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaModelPageOptimizationConfig');
