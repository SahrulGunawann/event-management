<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryExternalDisplayEvent extends \Google\Collection
{
  protected $collection_key = 'externalDisplayData';
  protected $externalDisplayDataType = GoogleChromeManagementV1TelemetryExternalDisplayData::class;
  protected $externalDisplayDataDataType = 'array';

  
  public function setExternalDisplayData($externalDisplayData)
  {
    $this->externalDisplayData = $externalDisplayData;
  }
  
  public function getExternalDisplayData()
  {
    return $this->externalDisplayData;
  }
}


class_alias(GoogleChromeManagementV1TelemetryExternalDisplayEvent::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryExternalDisplayEvent');
