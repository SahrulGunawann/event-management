<?php


namespace Google\Service\ServiceManagement;

class GenerateConfigReportResponse extends \Google\Collection
{
  protected $collection_key = 'diagnostics';
  protected $changeReportsType = ChangeReport::class;
  protected $changeReportsDataType = 'array';
  protected $diagnosticsType = Diagnostic::class;
  protected $diagnosticsDataType = 'array';
  
  public $id;
  
  public $serviceName;

  
  public function setChangeReports($changeReports)
  {
    $this->changeReports = $changeReports;
  }
  
  public function getChangeReports()
  {
    return $this->changeReports;
  }
  
  public function setDiagnostics($diagnostics)
  {
    $this->diagnostics = $diagnostics;
  }
  
  public function getDiagnostics()
  {
    return $this->diagnostics;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
}


class_alias(GenerateConfigReportResponse::class, 'Google_Service_ServiceManagement_GenerateConfigReportResponse');
