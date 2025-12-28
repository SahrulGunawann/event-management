<?php


namespace Google\Service\DatabaseMigrationService;

class ConditionalColumnSetValue extends \Google\Model
{
  
  public $customFeatures;
  protected $sourceNumericFilterType = SourceNumericFilter::class;
  protected $sourceNumericFilterDataType = '';
  protected $sourceTextFilterType = SourceTextFilter::class;
  protected $sourceTextFilterDataType = '';
  protected $valueTransformationType = ValueTransformation::class;
  protected $valueTransformationDataType = '';

  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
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
  
  public function setValueTransformation(ValueTransformation $valueTransformation)
  {
    $this->valueTransformation = $valueTransformation;
  }
  
  public function getValueTransformation()
  {
    return $this->valueTransformation;
  }
}


class_alias(ConditionalColumnSetValue::class, 'Google_Service_DatabaseMigrationService_ConditionalColumnSetValue');
