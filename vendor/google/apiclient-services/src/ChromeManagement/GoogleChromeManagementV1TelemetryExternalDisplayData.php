<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryExternalDisplayData extends \Google\Model
{
  
  public $displayName;
  
  public $edidVersion;
  
  public $refreshRate;
  
  public $resolutionHorizontal;
  
  public $resolutionVertical;
  
  public $serialNumber;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEdidVersion($edidVersion)
  {
    $this->edidVersion = $edidVersion;
  }
  
  public function getEdidVersion()
  {
    return $this->edidVersion;
  }
  
  public function setRefreshRate($refreshRate)
  {
    $this->refreshRate = $refreshRate;
  }
  
  public function getRefreshRate()
  {
    return $this->refreshRate;
  }
  
  public function setResolutionHorizontal($resolutionHorizontal)
  {
    $this->resolutionHorizontal = $resolutionHorizontal;
  }
  
  public function getResolutionHorizontal()
  {
    return $this->resolutionHorizontal;
  }
  
  public function setResolutionVertical($resolutionVertical)
  {
    $this->resolutionVertical = $resolutionVertical;
  }
  
  public function getResolutionVertical()
  {
    return $this->resolutionVertical;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
}


class_alias(GoogleChromeManagementV1TelemetryExternalDisplayData::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryExternalDisplayData');
