<?php


namespace Google\Service\Verifiedaccess;

class CrowdStrikeAgent extends \Google\Model
{
  
  public $agentId;
  
  public $customerId;

  
  public function setAgentId($agentId)
  {
    $this->agentId = $agentId;
  }
  
  public function getAgentId()
  {
    return $this->agentId;
  }
  
  public function setCustomerId($customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
}


class_alias(CrowdStrikeAgent::class, 'Google_Service_Verifiedaccess_CrowdStrikeAgent');
