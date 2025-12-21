<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1WorkloadPartnerPermissions extends \Google\Model
{
  
  public $accessTransparencyLogsSupportCaseViewer;
  
  public $assuredWorkloadsMonitoring;
  
  public $dataLogsViewer;
  
  public $serviceAccessApprover;

  
  public function setAccessTransparencyLogsSupportCaseViewer($accessTransparencyLogsSupportCaseViewer)
  {
    $this->accessTransparencyLogsSupportCaseViewer = $accessTransparencyLogsSupportCaseViewer;
  }
  
  public function getAccessTransparencyLogsSupportCaseViewer()
  {
    return $this->accessTransparencyLogsSupportCaseViewer;
  }
  
  public function setAssuredWorkloadsMonitoring($assuredWorkloadsMonitoring)
  {
    $this->assuredWorkloadsMonitoring = $assuredWorkloadsMonitoring;
  }
  
  public function getAssuredWorkloadsMonitoring()
  {
    return $this->assuredWorkloadsMonitoring;
  }
  
  public function setDataLogsViewer($dataLogsViewer)
  {
    $this->dataLogsViewer = $dataLogsViewer;
  }
  
  public function getDataLogsViewer()
  {
    return $this->dataLogsViewer;
  }
  
  public function setServiceAccessApprover($serviceAccessApprover)
  {
    $this->serviceAccessApprover = $serviceAccessApprover;
  }
  
  public function getServiceAccessApprover()
  {
    return $this->serviceAccessApprover;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1WorkloadPartnerPermissions::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1WorkloadPartnerPermissions');
