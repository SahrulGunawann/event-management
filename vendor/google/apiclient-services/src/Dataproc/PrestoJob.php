<?php


namespace Google\Service\Dataproc;

class PrestoJob extends \Google\Collection
{
  protected $collection_key = 'clientTags';
  
  public $clientTags;
  
  public $continueOnFailure;
  protected $loggingConfigType = LoggingConfig::class;
  protected $loggingConfigDataType = '';
  
  public $outputFormat;
  
  public $properties;
  
  public $queryFileUri;
  protected $queryListType = QueryList::class;
  protected $queryListDataType = '';

  
  public function setClientTags($clientTags)
  {
    $this->clientTags = $clientTags;
  }
  
  public function getClientTags()
  {
    return $this->clientTags;
  }
  
  public function setContinueOnFailure($continueOnFailure)
  {
    $this->continueOnFailure = $continueOnFailure;
  }
  
  public function getContinueOnFailure()
  {
    return $this->continueOnFailure;
  }
  
  public function setLoggingConfig(LoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
  }
  
  public function setOutputFormat($outputFormat)
  {
    $this->outputFormat = $outputFormat;
  }
  
  public function getOutputFormat()
  {
    return $this->outputFormat;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setQueryFileUri($queryFileUri)
  {
    $this->queryFileUri = $queryFileUri;
  }
  
  public function getQueryFileUri()
  {
    return $this->queryFileUri;
  }
  
  public function setQueryList(QueryList $queryList)
  {
    $this->queryList = $queryList;
  }
  
  public function getQueryList()
  {
    return $this->queryList;
  }
}


class_alias(PrestoJob::class, 'Google_Service_Dataproc_PrestoJob');
