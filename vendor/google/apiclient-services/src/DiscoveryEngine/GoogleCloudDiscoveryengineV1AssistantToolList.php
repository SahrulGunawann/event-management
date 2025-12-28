<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantToolList extends \Google\Collection
{
  protected $collection_key = 'toolInfo';
  protected $toolInfoType = GoogleCloudDiscoveryengineV1AssistantToolInfo::class;
  protected $toolInfoDataType = 'array';

  
  public function setToolInfo($toolInfo)
  {
    $this->toolInfo = $toolInfo;
  }
  
  public function getToolInfo()
  {
    return $this->toolInfo;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistantToolList::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantToolList');
