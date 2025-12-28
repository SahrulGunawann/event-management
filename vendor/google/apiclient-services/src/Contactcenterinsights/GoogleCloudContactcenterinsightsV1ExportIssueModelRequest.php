<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ExportIssueModelRequest extends \Google\Model
{
  protected $gcsDestinationType = GoogleCloudContactcenterinsightsV1ExportIssueModelRequestGcsDestination::class;
  protected $gcsDestinationDataType = '';
  
  public $name;

  
  public function setGcsDestination(GoogleCloudContactcenterinsightsV1ExportIssueModelRequestGcsDestination $gcsDestination)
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


class_alias(GoogleCloudContactcenterinsightsV1ExportIssueModelRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ExportIssueModelRequest');
