<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantToolInfo extends \Google\Model
{
  
  public $toolDisplayName;
  
  public $toolName;

  
  public function setToolDisplayName($toolDisplayName)
  {
    $this->toolDisplayName = $toolDisplayName;
  }
  
  public function getToolDisplayName()
  {
    return $this->toolDisplayName;
  }
  
  public function setToolName($toolName)
  {
    $this->toolName = $toolName;
  }
  
  public function getToolName()
  {
    return $this->toolName;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistantToolInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantToolInfo');
