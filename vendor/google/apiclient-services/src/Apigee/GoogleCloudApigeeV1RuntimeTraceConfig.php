<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1RuntimeTraceConfig extends \Google\Collection
{
  
  public const EXPORTER_EXPORTER_UNSPECIFIED = 'EXPORTER_UNSPECIFIED';
  
  public const EXPORTER_JAEGER = 'JAEGER';
  
  public const EXPORTER_CLOUD_TRACE = 'CLOUD_TRACE';
  protected $collection_key = 'overrides';
  
  public $endpoint;
  
  public $exporter;
  
  public $name;
  protected $overridesType = GoogleCloudApigeeV1RuntimeTraceConfigOverride::class;
  protected $overridesDataType = 'array';
  
  public $revisionCreateTime;
  
  public $revisionId;
  protected $samplingConfigType = GoogleCloudApigeeV1RuntimeTraceSamplingConfig::class;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOverrides($overrides)
  {
    $this->overrides = $overrides;
  }
  
  public function getOverrides()
  {
    return $this->overrides;
  }
  
  public function setRevisionCreateTime($revisionCreateTime)
  {
    $this->revisionCreateTime = $revisionCreateTime;
  }
  
  public function getRevisionCreateTime()
  {
    return $this->revisionCreateTime;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setSamplingConfig(GoogleCloudApigeeV1RuntimeTraceSamplingConfig $samplingConfig)
  {
    $this->samplingConfig = $samplingConfig;
  }
  
  public function getSamplingConfig()
  {
    return $this->samplingConfig;
  }
}


class_alias(GoogleCloudApigeeV1RuntimeTraceConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1RuntimeTraceConfig');
