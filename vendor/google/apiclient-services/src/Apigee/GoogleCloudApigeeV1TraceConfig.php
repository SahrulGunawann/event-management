<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1TraceConfig extends \Google\Model
{
  
  public const EXPORTER_EXPORTER_UNSPECIFIED = 'EXPORTER_UNSPECIFIED';
  
  public const EXPORTER_JAEGER = 'JAEGER';
  
  public const EXPORTER_CLOUD_TRACE = 'CLOUD_TRACE';
  
  public $endpoint;
  
  public $exporter;
  protected $samplingConfigType = GoogleCloudApigeeV1TraceSamplingConfig::class;
  protected $samplingConfigDataType = '';

  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setExporter($exporter)
  {
    $this->exporter = $exporter;
  }
  
  public function getExporter()
  {
    return $this->exporter;
  }
  
  public function setSamplingConfig(GoogleCloudApigeeV1TraceSamplingConfig $samplingConfig)
  {
    $this->samplingConfig = $samplingConfig;
  }
  
  public function getSamplingConfig()
  {
    return $this->samplingConfig;
  }
}


class_alias(GoogleCloudApigeeV1TraceConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1TraceConfig');
