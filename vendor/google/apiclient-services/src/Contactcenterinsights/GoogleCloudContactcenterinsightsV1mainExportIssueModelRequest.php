<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainExportIssueModelRequest extends \Google\Model
{
  protected $gcsDestinationType = GoogleCloudContactcenterinsightsV1mainExportIssueModelRequestGcsDestination::class;
  protected $gcsDestinationDataType = '';
  
  public $name;

  
  public function setGcsDestination(GoogleCloudContactcenterinsightsV1mainExportIssueModelRequestGcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainExportIssueModelRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainExportIssueModelRequest');
