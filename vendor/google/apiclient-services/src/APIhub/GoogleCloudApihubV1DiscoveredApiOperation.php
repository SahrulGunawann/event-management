<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1DiscoveredApiOperation extends \Google\Collection
{
  
  public const CLASSIFICATION_CLASSIFICATION_UNSPECIFIED = 'CLASSIFICATION_UNSPECIFIED';
  
  public const CLASSIFICATION_KNOWN = 'KNOWN';
  
  public const CLASSIFICATION_UNKNOWN = 'UNKNOWN';
  protected $collection_key = 'matchResults';
  
  public $classification;
  
  public $count;
  
  public $createTime;
  
  public $firstSeenTime;
  protected $httpOperationType = GoogleCloudApihubV1HttpOperationDetails::class;
  protected $httpOperationDataType = '';
  
  public $lastSeenTime;
  protected $matchResultsType = GoogleCloudApihubV1MatchResult::class;
  protected $matchResultsDataType = 'array';
  
  public $name;
  protected $sourceMetadataType = GoogleCloudApihubV1SourceMetadata::class;
  protected $sourceMetadataDataType = '';
  
  public $updateTime;

  
  public function setClassification($classification)
  {
    $this->classification = $classification;
  }
  
  public function getClassification()
  {
    return $this->classification;
  }
  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFirstSeenTime($firstSeenTime)
  {
    $this->firstSeenTime = $firstSeenTime;
  }
  
  public function getFirstSeenTime()
  {
    return $this->firstSeenTime;
  }
  
  public function setHttpOperation(GoogleCloudApihubV1HttpOperationDetails $httpOperation)
  {
    $this->httpOperation = $httpOperation;
  }
  
  public function getHttpOperation()
  {
    return $this->httpOperation;
  }
  
  public function setLastSeenTime($lastSeenTime)
  {
    $this->lastSeenTime = $lastSeenTime;
  }
  
  public function getLastSeenTime()
  {
    return $this->lastSeenTime;
  }
  
  public function setMatchResults($matchResults)
  {
    $this->matchResults = $matchResults;
  }
  
  public function getMatchResults()
  {
    return $this->matchResults;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSourceMetadata(GoogleCloudApihubV1SourceMetadata $sourceMetadata)
  {
    $this->sourceMetadata = $sourceMetadata;
  }
  
  public function getSourceMetadata()
  {
    return $this->sourceMetadata;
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


class_alias(GoogleCloudApihubV1DiscoveredApiOperation::class, 'Google_Service_APIhub_GoogleCloudApihubV1DiscoveredApiOperation');
