<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1RunReportJobResponse extends \Google\Model
{
  protected $reportJobType = GoogleCloudChannelV1ReportJob::class;
  protected $reportJobDataType = '';
  protected $reportMetadataType = GoogleCloudChannelV1ReportResultsMetadata::class;
  protected $reportMetadataDataType = '';

  
  public function setReportJob(GoogleCloudChannelV1ReportJob $reportJob)
  {
    $this->reportJob = $reportJob;
  }
  
  public function getReportJob()
  {
    return $this->reportJob;
  }
  
  public function setReportMetadata(GoogleCloudChannelV1ReportResultsMetadata $reportMetadata)
  {
    $this->reportMetadata = $reportMetadata;
  }
  
  public function getReportMetadata()
  {
    return $this->reportMetadata;
  }
}


class_alias(GoogleCloudChannelV1RunReportJobResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1RunReportJobResponse');
