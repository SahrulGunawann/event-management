<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3FieldTierMetadata extends \Google\Model
{
  
  public $tierLevel;

  
  public function setTierLevel($tierLevel)
  {
    $this->tierLevel = $tierLevel;
  }
  
  public function getTierLevel()
  {
    return $this->tierLevel;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3FieldTierMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3FieldTierMetadata');
