<?php


namespace Google\Service\Eventarc;

class GoogleCloudEventarcV1PipelineDestinationNetworkConfig extends \Google\Model
{
  
  public $networkAttachment;

  
  public function setNetworkAttachment($networkAttachment)
  {
    $this->networkAttachment = $networkAttachment;
  }
  
  public function getNetworkAttachment()
  {
    return $this->networkAttachment;
  }
}


class_alias(GoogleCloudEventarcV1PipelineDestinationNetworkConfig::class, 'Google_Service_Eventarc_GoogleCloudEventarcV1PipelineDestinationNetworkConfig');
