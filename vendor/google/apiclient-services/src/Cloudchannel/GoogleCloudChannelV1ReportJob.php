<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ReportJob extends \Google\Model
{
  
  public $name;
  protected $reportStatusType = GoogleCloudChannelV1ReportStatus::class;
  protected $reportStatusDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReportStatus(GoogleCloudChannelV1ReportStatus $reportStatus)
  {
    $this->reportStatus = $reportStatus;
  }
  
  public function getReportStatus()
  {
    return $this->reportStatus;
  }
}


class_alias(GoogleCloudChannelV1ReportJob::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ReportJob');
