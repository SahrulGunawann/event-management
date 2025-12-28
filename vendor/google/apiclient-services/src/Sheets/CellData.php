<?php


namespace Google\Service\Sheets;

class CellData extends \Google\Collection
{
  protected $collection_key = 'textFormatRuns';
  protected $chipRunsType = ChipRun::class;
  protected $chipRunsDataType = 'array';
  protected $dataSourceFormulaType = DataSourceFormula::class;
  protected $dataSourceFormulaDataType = '';
  protected $dataSourceTableType = DataSourceTable::class;
  protected $dataSourceTableDataType = '';
  protected $dataValidationType = DataValidationRule::class;
  protected $dataValidationDataType = '';
  protected $effectiveFormatType = CellFormat::class;
  protected $effectiveFormatDataType = '';
  protected $effectiveValueType = ExtendedValue::class;
  protected $effectiveValueDataType = '';
  
  public $formattedValue;
  
  public $hyperlink;
  
  public $note;
  protected $pivotTableType = PivotTable::class;
  protected $pivotTableDataType = '';
  protected $textFormatRunsType = TextFormatRun::class;
  protected $textFormatRunsDataType = 'array';
  protected $userEnteredFormatType = CellFormat::class;
  protected $userEnteredFormatDataType = '';
  protected $userEnteredValueType = ExtendedValue::class;
  protected $userEnteredValueDataType = '';

  
  public function setChipRuns($chipRuns)
  {
    $this->chipRuns = $chipRuns;
  }
  
  public function getChipRuns()
  {
    return $this->chipRuns;
  }
  
  public function setDataSourceFormula(DataSourceFormula $dataSourceFormula)
  {
    $this->dataSourceFormula = $dataSourceFormula;
  }
  
  public function getDataSourceFormula()
  {
    return $this->dataSourceFormula;
  }
  
  public function setDataSourceTable(DataSourceTable $dataSourceTable)
  {
    $this->dataSourceTable = $dataSourceTable;
  }
  
  public function getDataSourceTable()
  {
    return $this->dataSourceTable;
  }
  
  public function setDataValidation(DataValidationRule $dataValidation)
  {
    $this->dataValidation = $dataValidation;
  }
  
  public function getDataValidation()
  {
    return $this->dataValidation;
  }
  
  public function setEffectiveFormat(CellFormat $effectiveFormat)
  {
    $this->effectiveFormat = $effectiveFormat;
  }
  
  public function getEffectiveFormat()
  {
    return $this->effectiveFormat;
  }
  
  public function setEffectiveValue(ExtendedValue $effectiveValue)
  {
    $this->effectiveValue = $effectiveValue;
  }
  
  public function getEffectiveValue()
  {
    return $this->effectiveValue;
  }
  
  public function setFormattedValue($formattedValue)
  {
    $this->formattedValue = $formattedValue;
  }
  
  public function getFormattedValue()
  {
    return $this->formattedValue;
  }
  
  public function setHyperlink($hyperlink)
  {
    $this->hyperlink = $hyperlink;
  }
  
  public function getHyperlink()
  {
    return $this->hyperlink;
  }
  
  public function setNote($note)
  {
    $this->note = $note;
  }
  
  public function getNote()
  {
    return $this->note;
  }
  
  public function setPivotTable(PivotTable $pivotTable)
  {
    $this->pivotTable = $pivotTable;
  }
  
  public function getPivotTable()
  {
    return $this->pivotTable;
  }
  
  public function setTextFormatRuns($textFormatRuns)
  {
    $this->textFormatRuns = $textFormatRuns;
  }
  
  public function getTextFormatRuns()
  {
    return $this->textFormatRuns;
  }
  
  public function setUserEnteredFormat(CellFormat $userEnteredFormat)
  {
    $this->userEnteredFormat = $userEnteredFormat;
  }
  
  public function getUserEnteredFormat()
  {
    return $this->userEnteredFormat;
  }
  
  public function setUserEnteredValue(ExtendedValue $userEnteredValue)
  {
    $this->userEnteredValue = $userEnteredValue;
  }
  
  public function getUserEnteredValue()
  {
    return $this->userEnteredValue;
  }
}


class_alias(CellData::class, 'Google_Service_Sheets_CellData');
