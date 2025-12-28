<?php


namespace Google\Service\Monitoring;

class CreateCollectdTimeSeriesRequest extends \Google\Collection
{
  protected $collection_key = 'collectdPayloads';
  protected $collectdPayloadsType = CollectdPayload::class;
  protected $collectdPayloadsDataType = 'array';
  
  public $collectdVersion;
  protected $resourceType = MonitoredResource::class;
  protected $resourceDataType = '';

  
  public function setCollectdPayloads($collectdPayloads)
  {
    $this->collectdPayloads = $collectdPayloads;
  }
  
  public function getCollectdPayloads()
  {
    return $this->collectdPayloads;
  }
  
  public function setCollectdVersion($collectdVersion)
  {
    $this->collectdVersion = $collectdVersion;
  }
  
  public function getCollectdVersion()
  {
    return $this->collectdVersion;
  }
  
  public function setResource(MonitoredResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(CreateCollectdTimeSeriesRequest::class, 'Google_Service_Monitoring_CreateCollectdTimeSeriesRequest');
