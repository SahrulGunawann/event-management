<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1GraphicsStatusReport extends \Google\Collection
{
  protected $collection_key = 'displays';
  protected $displaysType = GoogleChromeManagementV1DisplayInfo::class;
  protected $displaysDataType = 'array';
  
  public $reportTime;

  
  public function setDisplays($displays)
  {
    $this->displays = $displays;
  }
  
  public function getDisplays()
  {
    return $this->displays;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
}


class_alias(GoogleChromeManagementV1GraphicsStatusReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1GraphicsStatusReport');
