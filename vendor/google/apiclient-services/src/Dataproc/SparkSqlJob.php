<?php


namespace Google\Service\Dataproc;

class SparkSqlJob extends \Google\Collection
{
  protected $collection_key = 'jarFileUris';
  
  public $jarFileUris;
  protected $loggingConfigType = LoggingConfig::class;
  protected $loggingConfigDataType = '';
  
  public $properties;
  
  public $queryFileUri;
  protected $queryListType = QueryList::class;
  protected $queryListDataType = '';
  
  public $scriptVariables;

  
  public function setJarFileUris($jarFileUris)
  {
    $this->jarFileUris = $jarFileUris;
  }
  
  public function getJarFileUris()
  {
    return $this->jarFileUris;
  }
  
  public function setLoggingConfig(LoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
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
  
  public function setScriptVariables($scriptVariables)
  {
    $this->scriptVariables = $scriptVariables;
  }
  
  public function getScriptVariables()
  {
    return $this->scriptVariables;
  }
}


class_alias(SparkSqlJob::class, 'Google_Service_Dataproc_SparkSqlJob');
