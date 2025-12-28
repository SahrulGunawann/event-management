<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1IngestConversationsRequestConversationConfig extends \Google\Model
{
  
  public $agentChannel;
  
  public $agentId;
  
  public $customerChannel;

  
  public function setAgentChannel($agentChannel)
  {
    $this->agentChannel = $agentChannel;
  }
  
  public function getAgentChannel()
  {
    return $this->agentChannel;
  }
  
  public function setAgentId($agentId)
  {
    $this->agentId = $agentId;
  }
  
  public function getAgentId()
  {
    return $this->agentId;
  }
  
  public function setCustomerChannel($customerChannel)
  {
    $this->customerChannel = $customerChannel;
  }
  
  public function getCustomerChannel()
  {
    return $this->customerChannel;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1IngestConversationsRequestConversationConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1IngestConversationsRequestConversationConfig');
