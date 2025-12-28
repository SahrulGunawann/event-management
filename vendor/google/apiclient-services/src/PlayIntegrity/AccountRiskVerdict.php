<?php


namespace Google\Service\PlayIntegrity;

class AccountRiskVerdict extends \Google\Model
{
  
  public $risk;
  
  public $riskLevel;

  
  public function setRisk($risk)
  {
    $this->risk = $risk;
  }
  
  public function getRisk()
  {
    return $this->risk;
  }
  
  public function setRiskLevel($riskLevel)
  {
    $this->riskLevel = $riskLevel;
  }
  
  public function getRiskLevel()
  {
    return $this->riskLevel;
  }
}


class_alias(AccountRiskVerdict::class, 'Google_Service_PlayIntegrity_AccountRiskVerdict');
