<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PscInterfaceConfig extends \Google\Collection
{
  protected $collection_key = 'dnsPeeringConfigs';
  protected $dnsPeeringConfigsType = GoogleCloudAiplatformV1DnsPeeringConfig::class;
  protected $dnsPeeringConfigsDataType = 'array';
  
  public $networkAttachment;

  
  public function setDnsPeeringConfigs($dnsPeeringConfigs)
  {
    $this->dnsPeeringConfigs = $dnsPeeringConfigs;
  }
  
  public function getDnsPeeringConfigs()
  {
    return $this->dnsPeeringConfigs;
  }
  
  public function setNetworkAttachment($networkAttachment)
  {
    $this->networkAttachment = $networkAttachment;
  }
  
  public function getNetworkAttachment()
  {
    return $this->networkAttachment;
  }
}


class_alias(GoogleCloudAiplatformV1PscInterfaceConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PscInterfaceConfig');
