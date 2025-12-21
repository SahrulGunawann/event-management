<?php


namespace Google\Service\CloudAlloyDBAdmin;

class QuantityBasedExpiry extends \Google\Model
{
  
  public $retentionCount;
  
  public $totalRetentionCount;

  
  public function setRetentionCount($retentionCount)
  {
    $this->retentionCount = $retentionCount;
  }
  
  public function getRetentionCount()
  {
    return $this->retentionCount;
  }
  
  public function setTotalRetentionCount($totalRetentionCount)
  {
    $this->totalRetentionCount = $totalRetentionCount;
  }
  
  public function getTotalRetentionCount()
  {
    return $this->totalRetentionCount;
  }
}


class_alias(QuantityBasedExpiry::class, 'Google_Service_CloudAlloyDBAdmin_QuantityBasedExpiry');
