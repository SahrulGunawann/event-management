<?php


namespace Google\Service\SecurityCommandCenter;

class SimulateSecurityHealthAnalyticsCustomModuleResponse extends \Google\Model
{
  protected $resultType = SimulatedResult::class;
  protected $resultDataType = '';

  
  public function setResult(SimulatedResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(SimulateSecurityHealthAnalyticsCustomModuleResponse::class, 'Google_Service_SecurityCommandCenter_SimulateSecurityHealthAnalyticsCustomModuleResponse');
