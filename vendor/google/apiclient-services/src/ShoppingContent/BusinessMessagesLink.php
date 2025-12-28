<?php


namespace Google\Service\ShoppingContent;

class BusinessMessagesLink extends \Google\Model
{
  
  public $agentId;
  
  public $businessMessagesLinkId;

  
  public function setAgentId($agentId)
  {
    $this->agentId = $agentId;
  }
  
  public function getAgentId()
  {
    return $this->agentId;
  }
  
  public function setBusinessMessagesLinkId($businessMessagesLinkId)
  {
    $this->businessMessagesLinkId = $businessMessagesLinkId;
  }
  
  public function getBusinessMessagesLinkId()
  {
    return $this->businessMessagesLinkId;
  }
}


class_alias(BusinessMessagesLink::class, 'Google_Service_ShoppingContent_BusinessMessagesLink');
