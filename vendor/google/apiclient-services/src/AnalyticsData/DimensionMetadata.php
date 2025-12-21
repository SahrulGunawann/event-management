<?php


namespace Google\Service\AnalyticsData;

class DimensionMetadata extends \Google\Collection
{
  protected $collection_key = 'deprecatedApiNames';
  
  public $apiName;
  
  public $category;
  
  public $customDefinition;
  
  public $deprecatedApiNames;
  
  public $description;
  
  public $uiName;

  
  public function setApiName($apiName)
  {
    $this->apiName = $apiName;
  }
  
  public function getApiName()
  {
    return $this->apiName;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setCustomDefinition($customDefinition)
  {
    $this->customDefinition = $customDefinition;
  }
  
  public function getCustomDefinition()
  {
    return $this->customDefinition;
  }
  
  public function setDeprecatedApiNames($deprecatedApiNames)
  {
    $this->deprecatedApiNames = $deprecatedApiNames;
  }
  
  public function getDeprecatedApiNames()
  {
    return $this->deprecatedApiNames;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setUiName($uiName)
  {
    $this->uiName = $uiName;
  }
  
  public function getUiName()
  {
    return $this->uiName;
  }
}


class_alias(DimensionMetadata::class, 'Google_Service_AnalyticsData_DimensionMetadata');
