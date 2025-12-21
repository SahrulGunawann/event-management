<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainDimensionConversationalAgentsToolDimensionMetadata extends \Google\Model
{
  
  public $toolDisplayName;
  
  public $toolId;

  
  public function setToolDisplayName($toolDisplayName)
  {
    $this->toolDisplayName = $toolDisplayName;
  }
  
  public function getToolDisplayName()
  {
    return $this->toolDisplayName;
  }
  
  public function setToolId($toolId)
  {
    $this->toolId = $toolId;
  }
  
  public function getToolId()
  {
    return $this->toolId;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainDimensionConversationalAgentsToolDimensionMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainDimensionConversationalAgentsToolDimensionMetadata');
