<?php


namespace Google\Service\SaaSServiceManagement;

class ErrorBudget extends \Google\Model
{
  
  public $allowedCount;
  
  public $allowedPercentage;

  
  public function setAllowedCount($allowedCount)
  {
    $this->allowedCount = $allowedCount;
  }
  
  public function getAllowedCount()
  {
    return $this->allowedCount;
  }
  
  public function setAllowedPercentage($allowedPercentage)
  {
    $this->allowedPercentage = $allowedPercentage;
  }
  
  public function getAllowedPercentage()
  {
    return $this->allowedPercentage;
  }
}


class_alias(ErrorBudget::class, 'Google_Service_SaaSServiceManagement_ErrorBudget');
