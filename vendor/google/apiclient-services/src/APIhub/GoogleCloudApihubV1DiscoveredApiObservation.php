<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1DiscoveredApiObservation extends \Google\Collection
{
  
  public const STYLE_STYLE_UNSPECIFIED = 'STYLE_UNSPECIFIED';
  
  public const STYLE_REST = 'REST';
  
  public const STYLE_GRPC = 'GRPC';
  
  public const STYLE_GRAPHQL = 'GRAPHQL';
  protected $collection_key = 'sourceTypes';
  
  public $apiOperationCount;
  
  public $createTime;
  
  public $hostname;
  
  public $knownOperationsCount;
  
  public $lastEventDetectedTime;
  
  public $name;
  
  public $origin;
  
  public $serverIps;
  
  public $sourceLocations;
  protected $sourceMetadataType = GoogleCloudApihubV1SourceMetadata::class;
  protected $sourceMetadataDataType = '';
  
  public $sourceTypes;
  
  public $style;
  
  public $unknownOperationsCount;
  
  public $updateTime;

  
  public function setApiOperationCount($apiOperationCount)
  {
    $this->apiOperationCount = $apiOperationCount;
  }
  
  public function getApiOperationCount()
  {
    return $this->apiOperationCount;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setKnownOperationsCount($knownOperationsCount)
  {
    $this->knownOperationsCount = $knownOperationsCount;
  }
  
  public function getKnownOperationsCount()
  {
    return $this->knownOperationsCount;
  }
  
  public function setLastEventDetectedTime($lastEventDetectedTime)
  {
    $this->lastEventDetectedTime = $lastEventDetectedTime;
  }
  
  public function getLastEventDetectedTime()
  {
    return $this->lastEventDetectedTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrigin($origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
  
  public function setServerIps($serverIps)
  {
    $this->serverIps = $serverIps;
  }
  
  public function getServerIps()
  {
    return $this->serverIps;
  }
  
  public function setSourceLocations($sourceLocations)
  {
    $this->sourceLocations = $sourceLocations;
  }
  
  public function getSourceLocations()
  {
    return $this->sourceLocations;
  }
  
  public function setSourceMetadata(GoogleCloudApihubV1SourceMetadata $sourceMetadata)
  {
    $this->sourceMetadata = $sourceMetadata;
  }
  
  public function getSourceMetadata()
  {
    return $this->sourceMetadata;
  }
  
  public function setSourceTypes($sourceTypes)
  {
    $this->sourceTypes = $sourceTypes;
  }
  
  public function getSourceTypes()
  {
    return $this->sourceTypes;
  }
  
  public function setStyle($style)
  {
    $this->style = $style;
  }
  
  public function getStyle()
  {
    return $this->style;
  }
  
  public function setUnknownOperationsCount($unknownOperationsCount)
  {
    $this->unknownOperationsCount = $unknownOperationsCount;
  }
  
  public function getUnknownOperationsCount()
  {
    return $this->unknownOperationsCount;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudApihubV1DiscoveredApiObservation::class, 'Google_Service_APIhub_GoogleCloudApihubV1DiscoveredApiObservation');
