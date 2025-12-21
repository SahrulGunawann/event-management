<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1RunReportJobResponse extends \Google\Model
{
  protected $reportJobType = GoogleCloudChannelV1alpha1ReportJob::class;
  protected $reportJobDataType = '';
  protected $reportMetadataType = GoogleCloudChannelV1alpha1ReportResultsMetadata::class;
  protected $reportMetadataDataType = '';

  
  public function setReportJob(GoogleCloudChannelV1alpha1ReportJob $reportJob)
  {
    $this->reportJob = $reportJob;
  }
  
  public function getReportJob()
  {
    return $this->reportJob;
  }
  
  public function setReportMetadata(GoogleCloudChannelV1alpha1ReportResultsMetadata $reportMetadata)
  {
    $this->reportMetadata = $reportMetadata;
  }
  
  public function getReportMetadata()
  {
    return $this->reportMetadata;
  }
}


class_alias(GoogleCloudChannelV1alpha1RunReportJobResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1RunReportJobResponse');
