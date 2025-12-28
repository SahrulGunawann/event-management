<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1BatchGetDocumentsMetadataResponseDocumentMetadata extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_INDEXED = 'INDEXED';
  
  public const STATE_NOT_IN_TARGET_SITE = 'NOT_IN_TARGET_SITE';
  
  public const STATE_NOT_IN_INDEX = 'NOT_IN_INDEX';
  
  public $dataIngestionSource;
  
  public $lastRefreshedTime;
  protected $matcherValueType = GoogleCloudDiscoveryengineV1BatchGetDocumentsMetadataResponseDocumentMetadataMatcherValue::class;
  protected $matcherValueDataType = '';
  
  public $state;

  
  public function setDataIngestionSource($dataIngestionSource)
  {
    $this->dataIngestionSource = $dataIngestionSource;
  }
  
  public function getDataIngestionSource()
  {
    return $this->dataIngestionSource;
  }
  
  public function setLastRefreshedTime($lastRefreshedTime)
  {
    $this->lastRefreshedTime = $lastRefreshedTime;
  }
  
  public function getLastRefreshedTime()
  {
    return $this->lastRefreshedTime;
  }
  
  public function setMatcherValue(GoogleCloudDiscoveryengineV1BatchGetDocumentsMetadataResponseDocumentMetadataMatcherValue $matcherValue)
  {
    $this->matcherValue = $matcherValue;
  }
  
  public function getMatcherValue()
  {
    return $this->matcherValue;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudDiscoveryengineV1BatchGetDocumentsMetadataResponseDocumentMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1BatchGetDocumentsMetadataResponseDocumentMetadata');
