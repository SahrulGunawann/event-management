<?php


namespace Google\Service\CloudSearch;

class FacetOptions extends \Google\Model
{
  protected $integerFacetingOptionsType = IntegerFacetingOptions::class;
  protected $integerFacetingOptionsDataType = '';
  
  public $numFacetBuckets;
  
  public $objectType;
  
  public $operatorName;
  
  public $sourceName;

  
  public function setIntegerFacetingOptions(IntegerFacetingOptions $integerFacetingOptions)
  {
    $this->integerFacetingOptions = $integerFacetingOptions;
  }
  
  public function getIntegerFacetingOptions()
  {
    return $this->integerFacetingOptions;
  }
  
  public function setNumFacetBuckets($numFacetBuckets)
  {
    $this->numFacetBuckets = $numFacetBuckets;
  }
  
  public function getNumFacetBuckets()
  {
    return $this->numFacetBuckets;
  }
  
  public function setObjectType($objectType)
  {
    $this->objectType = $objectType;
  }
  
  public function getObjectType()
  {
    return $this->objectType;
  }
  
  public function setOperatorName($operatorName)
  {
    $this->operatorName = $operatorName;
  }
  
  public function getOperatorName()
  {
    return $this->operatorName;
  }
  
  public function setSourceName($sourceName)
  {
    $this->sourceName = $sourceName;
  }
  
  public function getSourceName()
  {
    return $this->sourceName;
  }
}


class_alias(FacetOptions::class, 'Google_Service_CloudSearch_FacetOptions');
