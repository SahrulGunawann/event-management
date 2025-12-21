<?php


namespace Google\Service\DisplayVideo;

class BudgetSummary extends \Google\Model
{
  
  public $externalBudgetId;
  
  public $preTaxAmountMicros;
  protected $prismaCpeCodeType = PrismaCpeCode::class;
  protected $prismaCpeCodeDataType = '';
  
  public $taxAmountMicros;
  
  public $totalAmountMicros;

  
  public function setExternalBudgetId($externalBudgetId)
  {
    $this->externalBudgetId = $externalBudgetId;
  }
  
  public function getExternalBudgetId()
  {
    return $this->externalBudgetId;
  }
  
  public function setPreTaxAmountMicros($preTaxAmountMicros)
  {
    $this->preTaxAmountMicros = $preTaxAmountMicros;
  }
  
  public function getPreTaxAmountMicros()
  {
    return $this->preTaxAmountMicros;
  }
  
  public function setPrismaCpeCode(PrismaCpeCode $prismaCpeCode)
  {
    $this->prismaCpeCode = $prismaCpeCode;
  }
  
  public function getPrismaCpeCode()
  {
    return $this->prismaCpeCode;
  }
  
  public function setTaxAmountMicros($taxAmountMicros)
  {
    $this->taxAmountMicros = $taxAmountMicros;
  }
  
  public function getTaxAmountMicros()
  {
    return $this->taxAmountMicros;
  }
  
  public function setTotalAmountMicros($totalAmountMicros)
  {
    $this->totalAmountMicros = $totalAmountMicros;
  }
  
  public function getTotalAmountMicros()
  {
    return $this->totalAmountMicros;
  }
}


class_alias(BudgetSummary::class, 'Google_Service_DisplayVideo_BudgetSummary');
