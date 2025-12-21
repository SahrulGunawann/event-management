<?php


namespace Google\Service\Dataproc;

class SparkSqlBatch extends \Google\Collection
{
  protected $collection_key = 'jarFileUris';
  
  public $jarFileUris;
  
  public $queryFileUri;
  
  public $queryVariables;

  
  public function setJarFileUris($jarFileUris)
  {
    $this->jarFileUris = $jarFileUris;
  }
  
  public function getJarFileUris()
  {
    return $this->jarFileUris;
  }
  
  public function setQueryFileUri($queryFileUri)
  {
    $this->queryFileUri = $queryFileUri;
  }
  
  public function getQueryFileUri()
  {
    return $this->queryFileUri;
  }
  
  public function setQueryVariables($queryVariables)
  {
    $this->queryVariables = $queryVariables;
  }
  
  public function getQueryVariables()
  {
    return $this->queryVariables;
  }
}


class_alias(SparkSqlBatch::class, 'Google_Service_Dataproc_SparkSqlBatch');
