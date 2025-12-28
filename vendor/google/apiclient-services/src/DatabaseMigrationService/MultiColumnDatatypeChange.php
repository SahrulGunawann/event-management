<?php


namespace Google\Service\DatabaseMigrationService;

class MultiColumnDatatypeChange extends \Google\Model
{
  
  public $customFeatures;
  
  public $newDataType;
  
  public $overrideFractionalSecondsPrecision;
  
  public $overrideLength;
  
  public $overridePrecision;
  
  public $overrideScale;
  
  public $sourceDataTypeFilter;
  protected $sourceNumericFilterType = SourceNumericFilter::class;
  protected $sourceNumericFilterDataType = '';
  protected $sourceTextFilterType = SourceTextFilter::class;
  protected $sourceTextFilterDataType = '';

  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
  }
  
  public function setNewDataType($newDataType)
  {
    $this->newDataType = $newDataType;
  }
  
  public function getNewDataType()
  {
    return $this->newDataType;
  }
  
  public function setOverrideFractionalSecondsPrecision($overrideFractionalSecondsPrecision)
  {
    $this->overrideFractionalSecondsPrecision = $overrideFractionalSecondsPrecision;
  }
  
  public function getOverrideFractionalSecondsPrecision()
  {
    return $this->overrideFractionalSecondsPrecision;
  }
  
  public function setOverrideLength($overrideLength)
  {
    $this->overrideLength = $overrideLength;
  }
  
  public function getOverrideLength()
  {
    return $this->overrideLength;
  }
  
  public function setOverridePrecision($overridePrecision)
  {
    $this->overridePrecision = $overridePrecision;
  }
  
  public function getOverridePrecision()
  {
    return $this->overridePrecision;
  }
  
  public function setOverrideScale($overrideScale)
  {
    $this->overrideScale = $overrideScale;
  }
  
  public function getOverrideScale()
  {
    return $this->overrideScale;
  }
  
  public function setSourceDataTypeFilter($sourceDataTypeFilter)
  {
    $this->sourceDataTypeFilter = $sourceDataTypeFilter;
  }
  
  public function getSourceDataTypeFilter()
  {
    return $this->sourceDataTypeFilter;
  }
  
  public function setSourceNumericFilter(SourceNumericFilter $sourceNumericFilter)
  {
    $this->sourceNumericFilter = $sourceNumericFilter;
  }
  
  public function getSourceNumericFilter()
  {
    return $this->sourceNumericFilter;
  }
  
  public function setSourceTextFilter(SourceTextFilter $sourceTextFilter)
  {
    $this->sourceTextFilter = $sourceTextFilter;
  }
  
  public function getSourceTextFilter()
  {
    return $this->sourceTextFilter;
  }
}


class_alias(MultiColumnDatatypeChange::class, 'Google_Service_DatabaseMigrationService_MultiColumnDatatypeChange');
