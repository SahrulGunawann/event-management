<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ExportAnalyticsMetricsRequest extends \Google\Model
{
  
  public $filter;
  protected $outputConfigType = GoogleCloudRetailV2OutputConfig::class;
  protected $outputConfigDataType = '';

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setOutputConfig(GoogleCloudRetailV2OutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
}


class_alias(GoogleCloudRetailV2ExportAnalyticsMetricsRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ExportAnalyticsMetricsRequest');
