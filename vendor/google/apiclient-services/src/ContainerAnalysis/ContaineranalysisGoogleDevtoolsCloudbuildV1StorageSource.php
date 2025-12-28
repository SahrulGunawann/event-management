<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1StorageSource extends \Google\Model
{
  
  public const SOURCE_FETCHER_SOURCE_FETCHER_UNSPECIFIED = 'SOURCE_FETCHER_UNSPECIFIED';
  
  public const SOURCE_FETCHER_GSUTIL = 'GSUTIL';
  
  public const SOURCE_FETCHER_GCS_FETCHER = 'GCS_FETCHER';
  
  public $bucket;
  
  public $generation;
  
  public $object;
  
  public $sourceFetcher;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setObject($object)
  {
    $this->object = $object;
  }
  
  public function getObject()
  {
    return $this->object;
  }
  
  public function setSourceFetcher($sourceFetcher)
  {
    $this->sourceFetcher = $sourceFetcher;
  }
  
  public function getSourceFetcher()
  {
    return $this->sourceFetcher;
  }
}


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1StorageSource::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1StorageSource');
