<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ContentSqlScript extends \Google\Model
{
  
  public const ENGINE_QUERY_ENGINE_UNSPECIFIED = 'QUERY_ENGINE_UNSPECIFIED';
  
  public const ENGINE_SPARK = 'SPARK';
  
  public $engine;

  
  public function setEngine($engine)
  {
    $this->engine = $engine;
  }
  
  public function getEngine()
  {
    return $this->engine;
  }
}


class_alias(GoogleCloudDataplexV1ContentSqlScript::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ContentSqlScript');
