<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaReport extends \Google\Collection
{
  protected $collection_key = 'checks';
  protected $appBundleType = GoogleChecksReportV1alphaAppBundle::class;
  protected $appBundleDataType = '';
  protected $checksType = GoogleChecksReportV1alphaCheck::class;
  protected $checksDataType = 'array';
  protected $dataMonitoringType = GoogleChecksReportV1alphaDataMonitoring::class;
  protected $dataMonitoringDataType = '';
  
  public $name;
  
  public $resultsUri;

  
  public function setAppBundle(GoogleChecksReportV1alphaAppBundle $appBundle)
  {
    $this->appBundle = $appBundle;
  }
  
  public function getAppBundle()
  {
    return $this->appBundle;
  }
  
  public function setChecks($checks)
  {
    $this->checks = $checks;
  }
  
  public function getChecks()
  {
    return $this->checks;
  }
  
  public function setDataMonitoring(GoogleChecksReportV1alphaDataMonitoring $dataMonitoring)
  {
    $this->dataMonitoring = $dataMonitoring;
  }
  
  public function getDataMonitoring()
  {
    return $this->dataMonitoring;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResultsUri($resultsUri)
  {
    $this->resultsUri = $resultsUri;
  }
  
  public function getResultsUri()
  {
    return $this->resultsUri;
  }
}


class_alias(GoogleChecksReportV1alphaReport::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaReport');
