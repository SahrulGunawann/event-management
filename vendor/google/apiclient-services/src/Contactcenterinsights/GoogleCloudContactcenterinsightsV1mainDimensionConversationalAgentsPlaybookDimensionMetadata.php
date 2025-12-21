<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainDimensionConversationalAgentsPlaybookDimensionMetadata extends \Google\Model
{
  
  public $playbookDisplayName;
  
  public $playbookId;

  
  public function setPlaybookDisplayName($playbookDisplayName)
  {
    $this->playbookDisplayName = $playbookDisplayName;
  }
  
  public function getPlaybookDisplayName()
  {
    return $this->playbookDisplayName;
  }
  
  public function setPlaybookId($playbookId)
  {
    $this->playbookId = $playbookId;
  }
  
  public function getPlaybookId()
  {
    return $this->playbookId;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainDimensionConversationalAgentsPlaybookDimensionMetadata::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainDimensionConversationalAgentsPlaybookDimensionMetadata');
