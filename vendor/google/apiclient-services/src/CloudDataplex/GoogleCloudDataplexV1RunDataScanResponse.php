<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1RunDataScanResponse extends \Google\Model
{
  protected $jobType = GoogleCloudDataplexV1DataScanJob::class;
  protected $jobDataType = '';

  
  public function setJob(GoogleCloudDataplexV1DataScanJob $job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
}


class_alias(GoogleCloudDataplexV1RunDataScanResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1RunDataScanResponse');
