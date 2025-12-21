<?php


namespace Google\Service\Sheets;

class DataSourceColumn extends \Google\Model
{
  
  public $formula;
  protected $referenceType = DataSourceColumnReference::class;
  protected $referenceDataType = '';

  
  public function setFormula($formula)
  {
    $this->formula = $formula;
  }
  
  public function getFormula()
  {
    return $this->formula;
  }
  
  public function setReference(DataSourceColumnReference $reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
}


class_alias(DataSourceColumn::class, 'Google_Service_Sheets_DataSourceColumn');
