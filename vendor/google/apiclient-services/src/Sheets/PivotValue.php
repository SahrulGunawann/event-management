<?php


namespace Google\Service\Sheets;

class PivotValue extends \Google\Model
{
  
  public const CALCULATED_DISPLAY_TYPE_PIVOT_VALUE_CALCULATED_DISPLAY_TYPE_UNSPECIFIED = 'PIVOT_VALUE_CALCULATED_DISPLAY_TYPE_UNSPECIFIED';
  
  public const CALCULATED_DISPLAY_TYPE_PERCENT_OF_ROW_TOTAL = 'PERCENT_OF_ROW_TOTAL';
  
  public const CALCULATED_DISPLAY_TYPE_PERCENT_OF_COLUMN_TOTAL = 'PERCENT_OF_COLUMN_TOTAL';
  
  public const CALCULATED_DISPLAY_TYPE_PERCENT_OF_GRAND_TOTAL = 'PERCENT_OF_GRAND_TOTAL';
  
  public const SUMMARIZE_FUNCTION_PIVOT_STANDARD_VALUE_FUNCTION_UNSPECIFIED = 'PIVOT_STANDARD_VALUE_FUNCTION_UNSPECIFIED';
  
  public const SUMMARIZE_FUNCTION_SUM = 'SUM';
  
  public const SUMMARIZE_FUNCTION_COUNTA = 'COUNTA';
  
  public const SUMMARIZE_FUNCTION_COUNT = 'COUNT';
  
  public const SUMMARIZE_FUNCTION_COUNTUNIQUE = 'COUNTUNIQUE';
  
  public const SUMMARIZE_FUNCTION_AVERAGE = 'AVERAGE';
  
  public const SUMMARIZE_FUNCTION_MAX = 'MAX';
  
  public const SUMMARIZE_FUNCTION_MIN = 'MIN';
  
  public const SUMMARIZE_FUNCTION_MEDIAN = 'MEDIAN';
  
  public const SUMMARIZE_FUNCTION_PRODUCT = 'PRODUCT';
  
  public const SUMMARIZE_FUNCTION_STDEV = 'STDEV';
  
  public const SUMMARIZE_FUNCTION_STDEVP = 'STDEVP';
  
  public const SUMMARIZE_FUNCTION_VAR = 'VAR';
  
  public const SUMMARIZE_FUNCTION_VARP = 'VARP';
  
  public const SUMMARIZE_FUNCTION_CUSTOM = 'CUSTOM';
  
  public const SUMMARIZE_FUNCTION_NONE = 'NONE';
  
  public $calculatedDisplayType;
  protected $dataSourceColumnReferenceType = DataSourceColumnReference::class;
  protected $dataSourceColumnReferenceDataType = '';
  
  public $formula;
  
  public $name;
  
  public $sourceColumnOffset;
  
  public $summarizeFunction;

  
  public function setCalculatedDisplayType($calculatedDisplayType)
  {
    $this->calculatedDisplayType = $calculatedDisplayType;
  }
  
  public function getCalculatedDisplayType()
  {
    return $this->calculatedDisplayType;
  }
  
  public function setDataSourceColumnReference(DataSourceColumnReference $dataSourceColumnReference)
  {
    $this->dataSourceColumnReference = $dataSourceColumnReference;
  }
  
  public function getDataSourceColumnReference()
  {
    return $this->dataSourceColumnReference;
  }
  
  public function setFormula($formula)
  {
    $this->formula = $formula;
  }
  
  public function getFormula()
  {
    return $this->formula;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSourceColumnOffset($sourceColumnOffset)
  {
    $this->sourceColumnOffset = $sourceColumnOffset;
  }
  
  public function getSourceColumnOffset()
  {
    return $this->sourceColumnOffset;
  }
  
  public function setSummarizeFunction($summarizeFunction)
  {
    $this->summarizeFunction = $summarizeFunction;
  }
  
  public function getSummarizeFunction()
  {
    return $this->summarizeFunction;
  }
}


class_alias(PivotValue::class, 'Google_Service_Sheets_PivotValue');
