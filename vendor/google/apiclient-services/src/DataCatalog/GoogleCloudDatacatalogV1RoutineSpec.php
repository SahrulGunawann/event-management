<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1RoutineSpec extends \Google\Collection
{
  
  public const ROUTINE_TYPE_ROUTINE_TYPE_UNSPECIFIED = 'ROUTINE_TYPE_UNSPECIFIED';
  
  public const ROUTINE_TYPE_SCALAR_FUNCTION = 'SCALAR_FUNCTION';
  
  public const ROUTINE_TYPE_PROCEDURE = 'PROCEDURE';
  protected $collection_key = 'routineArguments';
  protected $bigqueryRoutineSpecType = GoogleCloudDatacatalogV1BigQueryRoutineSpec::class;
  protected $bigqueryRoutineSpecDataType = '';
  
  public $definitionBody;
  
  public $language;
  
  public $returnType;
  protected $routineArgumentsType = GoogleCloudDatacatalogV1RoutineSpecArgument::class;
  protected $routineArgumentsDataType = 'array';
  
  public $routineType;

  
  public function setBigqueryRoutineSpec(GoogleCloudDatacatalogV1BigQueryRoutineSpec $bigqueryRoutineSpec)
  {
    $this->bigqueryRoutineSpec = $bigqueryRoutineSpec;
  }
  
  public function getBigqueryRoutineSpec()
  {
    return $this->bigqueryRoutineSpec;
  }
  
  public function setDefinitionBody($definitionBody)
  {
    $this->definitionBody = $definitionBody;
  }
  
  public function getDefinitionBody()
  {
    return $this->definitionBody;
  }
  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setReturnType($returnType)
  {
    $this->returnType = $returnType;
  }
  
  public function getReturnType()
  {
    return $this->returnType;
  }
  
  public function setRoutineArguments($routineArguments)
  {
    $this->routineArguments = $routineArguments;
  }
  
  public function getRoutineArguments()
  {
    return $this->routineArguments;
  }
  
  public function setRoutineType($routineType)
  {
    $this->routineType = $routineType;
  }
  
  public function getRoutineType()
  {
    return $this->routineType;
  }
}


class_alias(GoogleCloudDatacatalogV1RoutineSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1RoutineSpec');
