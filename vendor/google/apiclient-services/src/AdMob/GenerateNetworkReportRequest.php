<?php


namespace Google\Service\AdMob;

class GenerateNetworkReportRequest extends \Google\Model
{
  protected $reportSpecType = NetworkReportSpec::class;
  protected $reportSpecDataType = '';

  
  public function setReportSpec(NetworkReportSpec $reportSpec)
  {
    $this->reportSpec = $reportSpec;
  }
  
  public function getReportSpec()
  {
    return $this->reportSpec;
  }
}


class_alias(GenerateNetworkReportRequest::class, 'Google_Service_AdMob_GenerateNetworkReportRequest');
