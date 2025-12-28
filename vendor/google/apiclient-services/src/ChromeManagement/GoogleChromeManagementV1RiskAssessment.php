<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1RiskAssessment extends \Google\Model
{
  
  public $assessment;
  
  public $detailsUrl;
  
  public $version;

  
  public function setAssessment($assessment)
  {
    $this->assessment = $assessment;
  }
  
  public function getAssessment()
  {
    return $this->assessment;
  }
  
  public function setDetailsUrl($detailsUrl)
  {
    $this->detailsUrl = $detailsUrl;
  }
  
  public function getDetailsUrl()
  {
    return $this->detailsUrl;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleChromeManagementV1RiskAssessment::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1RiskAssessment');
