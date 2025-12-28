<?php


namespace Google\Service\Sheets;

class PivotGroupLimit extends \Google\Model
{
  
  public $applyOrder;
  
  public $countLimit;

  
  public function setApplyOrder($applyOrder)
  {
    $this->applyOrder = $applyOrder;
  }
  
  public function getApplyOrder()
  {
    return $this->applyOrder;
  }
  
  public function setCountLimit($countLimit)
  {
    $this->countLimit = $countLimit;
  }
  
  public function getCountLimit()
  {
    return $this->countLimit;
  }
}


class_alias(PivotGroupLimit::class, 'Google_Service_Sheets_PivotGroupLimit');
