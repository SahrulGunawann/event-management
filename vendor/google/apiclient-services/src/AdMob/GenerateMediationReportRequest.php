<?php


namespace Google\Service\AdMob;

class GenerateMediationReportRequest extends \Google\Model
{
  protected $reportSpecType = MediationReportSpec::class;
  protected $reportSpecDataType = '';

  
  public function setReportSpec(MediationReportSpec $reportSpec)
  {
    $this->reportSpec = $reportSpec;
  }
  
  public function getReportSpec()
  {
    return $this->reportSpec;
  }
}


class_alias(GenerateMediationReportRequest::class, 'Google_Service_AdMob_GenerateMediationReportRequest');
