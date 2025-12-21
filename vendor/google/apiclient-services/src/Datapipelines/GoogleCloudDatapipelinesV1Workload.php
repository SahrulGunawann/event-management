<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1Workload extends \Google\Model
{
  protected $dataflowFlexTemplateRequestType = GoogleCloudDatapipelinesV1LaunchFlexTemplateRequest::class;
  protected $dataflowFlexTemplateRequestDataType = '';
  protected $dataflowLaunchTemplateRequestType = GoogleCloudDatapipelinesV1LaunchTemplateRequest::class;
  protected $dataflowLaunchTemplateRequestDataType = '';

  
  public function setDataflowFlexTemplateRequest(GoogleCloudDatapipelinesV1LaunchFlexTemplateRequest $dataflowFlexTemplateRequest)
  {
    $this->dataflowFlexTemplateRequest = $dataflowFlexTemplateRequest;
  }
  
  public function getDataflowFlexTemplateRequest()
  {
    return $this->dataflowFlexTemplateRequest;
  }
  
  public function setDataflowLaunchTemplateRequest(GoogleCloudDatapipelinesV1LaunchTemplateRequest $dataflowLaunchTemplateRequest)
  {
    $this->dataflowLaunchTemplateRequest = $dataflowLaunchTemplateRequest;
  }
  
  public function getDataflowLaunchTemplateRequest()
  {
    return $this->dataflowLaunchTemplateRequest;
  }
}


class_alias(GoogleCloudDatapipelinesV1Workload::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1Workload');
