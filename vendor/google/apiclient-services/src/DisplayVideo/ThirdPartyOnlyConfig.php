<?php


namespace Google\Service\DisplayVideo;

class ThirdPartyOnlyConfig extends \Google\Model
{
  
  public $pixelOrderIdReportingEnabled;

  
  public function setPixelOrderIdReportingEnabled($pixelOrderIdReportingEnabled)
  {
    $this->pixelOrderIdReportingEnabled = $pixelOrderIdReportingEnabled;
  }
  
  public function getPixelOrderIdReportingEnabled()
  {
    return $this->pixelOrderIdReportingEnabled;
  }
}


class_alias(ThirdPartyOnlyConfig::class, 'Google_Service_DisplayVideo_ThirdPartyOnlyConfig');
