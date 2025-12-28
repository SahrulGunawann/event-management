<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainConversationCallMetadata extends \Google\Model
{
  
  public $agentChannel;
  
  public $customerChannel;

  
  public function setAgentChannel($agentChannel)
  {
    $this->agentChannel = $agentChannel;
  }
  
  public function getAgentChannel()
  {
    return $this->agentChannel;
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


class_alias(GoogleCloudContactcenterinsightsV1mainConversationCallMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainConversationCallMetadata');
