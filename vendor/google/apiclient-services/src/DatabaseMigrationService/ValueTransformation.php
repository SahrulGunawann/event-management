<?php


namespace Google\Service\DatabaseMigrationService;

class ValueTransformation extends \Google\Model
{
  protected $applyHashType = ApplyHash::class;
  protected $applyHashDataType = '';
  protected $assignMaxValueType = DatamigrationEmpty::class;
  protected $assignMaxValueDataType = '';
  protected $assignMinValueType = DatamigrationEmpty::class;
  protected $assignMinValueDataType = '';
  protected $assignNullType = DatamigrationEmpty::class;
  protected $assignNullDataType = '';
  protected $assignSpecificValueType = AssignSpecificValue::class;
  protected $assignSpecificValueDataType = '';
  protected $doubleComparisonType = DoubleComparisonFilter::class;
  protected $doubleComparisonDataType = '';
  protected $intComparisonType = IntComparisonFilter::class;
  protected $intComparisonDataType = '';
  protected $isNullType = DatamigrationEmpty::class;
  protected $isNullDataType = '';
  protected $roundScaleType = RoundToScale::class;
  protected $roundScaleDataType = '';
  protected $valueListType = ValueListFilter::class;
  protected $valueListDataType = '';

  
  public function setApplyHash(ApplyHash $applyHash)
  {
    $this->applyHash = $applyHash;
  }
  
  public function getApplyHash()
  {
    return $this->applyHash;
  }
  
  public function setAssignMaxValue(DatamigrationEmpty $assignMaxValue)
  {
    $this->assignMaxValue = $assignMaxValue;
  }
  
  public function getAssignMaxValue()
  {
    return $this->assignMaxValue;
  }
  
  public function setAssignMinValue(DatamigrationEmpty $assignMinValue)
  {
    $this->assignMinValue = $assignMinValue;
  }
  
  public function getAssignMinValue()
  {
    return $this->assignMinValue;
  }
  
  public function setAssignNull(DatamigrationEmpty $assignNull)
  {
    $this->assignNull = $assignNull;
  }
  
  public function getAssignNull()
  {
    return $this->assignNull;
  }
  
  public function setAssignSpecificValue(AssignSpecificValue $assignSpecificValue)
  {
    $this->assignSpecificValue = $assignSpecificValue;
  }
  
  public function getAssignSpecificValue()
  {
    return $this->assignSpecificValue;
  }
  
  public function setDoubleComparison(DoubleComparisonFilter $doubleComparison)
  {
    $this->doubleComparison = $doubleComparison;
  }
  
  public function getDoubleComparison()
  {
    return $this->doubleComparison;
  }
  
  public function setIntComparison(IntComparisonFilter $intComparison)
  {
    $this->intComparison = $intComparison;
  }
  
  public function getIntComparison()
  {
    return $this->intComparison;
  }
  
  public function setIsNull(DatamigrationEmpty $isNull)
  {
    $this->isNull = $isNull;
  }
  
  public function getIsNull()
  {
    return $this->isNull;
  }
  
  public function setRoundScale(RoundToScale $roundScale)
  {
    $this->roundScale = $roundScale;
  }
  
  public function getRoundScale()
  {
    return $this->roundScale;
  }
  
  public function setValueList(ValueListFilter $valueList)
  {
    $this->valueList = $valueList;
  }
  
  public function getValueList()
  {
    return $this->valueList;
  }
}


class_alias(ValueTransformation::class, 'Google_Service_DatabaseMigrationService_ValueTransformation');
