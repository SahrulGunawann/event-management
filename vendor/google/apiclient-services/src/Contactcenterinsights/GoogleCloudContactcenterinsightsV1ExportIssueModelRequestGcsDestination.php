<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ExportIssueModelRequestGcsDestination extends \Google\Model
{
  
  public $objectUri;

  
  public function setObjectUri($objectUri)
  {
    $this->objectUri = $objectUri;
  }
  
  public function getObjectUri()
  {
    return $this->objectUri;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ExportIssueModelRequestGcsDestination::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ExportIssueModelRequestGcsDestination');
