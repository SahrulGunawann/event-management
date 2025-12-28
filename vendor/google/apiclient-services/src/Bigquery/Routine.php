<?php


namespace Google\Service\Bigquery;

class Routine extends \Google\Collection
{
  
  public const DATA_GOVERNANCE_TYPE_DATA_GOVERNANCE_TYPE_UNSPECIFIED = 'DATA_GOVERNANCE_TYPE_UNSPECIFIED';
  
  public const DATA_GOVERNANCE_TYPE_DATA_MASKING = 'DATA_MASKING';
  
  public const DETERMINISM_LEVEL_DETERMINISM_LEVEL_UNSPECIFIED = 'DETERMINISM_LEVEL_UNSPECIFIED';
  
  public const DETERMINISM_LEVEL_DETERMINISTIC = 'DETERMINISTIC';
  
  public const DETERMINISM_LEVEL_NOT_DETERMINISTIC = 'NOT_DETERMINISTIC';
  
  public const LANGUAGE_LANGUAGE_UNSPECIFIED = 'LANGUAGE_UNSPECIFIED';
  
  public const LANGUAGE_SQL = 'SQL';
  
  public const LANGUAGE_JAVASCRIPT = 'JAVASCRIPT';
  
  public const LANGUAGE_PYTHON = 'PYTHON';
  
  public const LANGUAGE_JAVA = 'JAVA';
  
  public const LANGUAGE_SCALA = 'SCALA';
  
  public const ROUTINE_TYPE_ROUTINE_TYPE_UNSPECIFIED = 'ROUTINE_TYPE_UNSPECIFIED';
  
  public const ROUTINE_TYPE_SCALAR_FUNCTION = 'SCALAR_FUNCTION';
  
  public const ROUTINE_TYPE_PROCEDURE = 'PROCEDURE';
  
  public const ROUTINE_TYPE_TABLE_VALUED_FUNCTION = 'TABLE_VALUED_FUNCTION';
  
  public const ROUTINE_TYPE_AGGREGATE_FUNCTION = 'AGGREGATE_FUNCTION';
  
  public const SECURITY_MODE_SECURITY_MODE_UNSPECIFIED = 'SECURITY_MODE_UNSPECIFIED';
  
  public const SECURITY_MODE_DEFINER = 'DEFINER';
  
  public const SECURITY_MODE_INVOKER = 'INVOKER';
  protected $collection_key = 'importedLibraries';
  protected $argumentsType = Argument::class;
  protected $argumentsDataType = 'array';
  
  public $creationTime;
  
  public $dataGovernanceType;
  
  public $definitionBody;
  
  public $description;
  
  public $determinismLevel;
  
  public $etag;
  protected $externalRuntimeOptionsType = ExternalRuntimeOptions::class;
  protected $externalRuntimeOptionsDataType = '';
  
  public $importedLibraries;
  
  public $language;
  
  public $lastModifiedTime;
  protected $pythonOptionsType = PythonOptions::class;
  protected $pythonOptionsDataType = '';
  protected $remoteFunctionOptionsType = RemoteFunctionOptions::class;
  protected $remoteFunctionOptionsDataType = '';
  protected $returnTableTypeType = StandardSqlTableType::class;
  protected $returnTableTypeDataType = '';
  protected $returnTypeType = StandardSqlDataType::class;
  protected $returnTypeDataType = '';
  protected $routineReferenceType = RoutineReference::class;
  protected $routineReferenceDataType = '';
  
  public $routineType;
  
  public $securityMode;
  protected $sparkOptionsType = SparkOptions::class;
  protected $sparkOptionsDataType = '';
  
  public $strictMode;

  
  public function setArguments($arguments)
  {
    $this->arguments = $arguments;
  }
  
  public function getArguments()
  {
    return $this->arguments;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDataGovernanceType($dataGovernanceType)
  {
    $this->dataGovernanceType = $dataGovernanceType;
  }
  
  public function getDataGovernanceType()
  {
    return $this->dataGovernanceType;
  }
  
  public function setDefinitionBody($definitionBody)
  {
    $this->definitionBody = $definitionBody;
  }
  
  public function getDefinitionBody()
  {
    return $this->definitionBody;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDeterminismLevel($determinismLevel)
  {
    $this->determinismLevel = $determinismLevel;
  }
  
  public function getDeterminismLevel()
  {
    return $this->determinismLevel;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExternalRuntimeOptions(ExternalRuntimeOptions $externalRuntimeOptions)
  {
    $this->externalRuntimeOptions = $externalRuntimeOptions;
  }
  
  public function getExternalRuntimeOptions()
  {
    return $this->externalRuntimeOptions;
  }
  
  public function setImportedLibraries($importedLibraries)
  {
    $this->importedLibraries = $importedLibraries;
  }
  
  public function getImportedLibraries()
  {
    return $this->importedLibraries;
  }
  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setPythonOptions(PythonOptions $pythonOptions)
  {
    $this->pythonOptions = $pythonOptions;
  }
  
  public function getPythonOptions()
  {
    return $this->pythonOptions;
  }
  
  public function setRemoteFunctionOptions(RemoteFunctionOptions $remoteFunctionOptions)
  {
    $this->remoteFunctionOptions = $remoteFunctionOptions;
  }
  
  public function getRemoteFunctionOptions()
  {
    return $this->remoteFunctionOptions;
  }
  
  public function setReturnTableType(StandardSqlTableType $returnTableType)
  {
    $this->returnTableType = $returnTableType;
  }
  
  public function getReturnTableType()
  {
    return $this->returnTableType;
  }
  
  public function setReturnType(StandardSqlDataType $returnType)
  {
    $this->returnType = $returnType;
  }
  
  public function getReturnType()
  {
    return $this->returnType;
  }
  
  public function setRoutineReference(RoutineReference $routineReference)
  {
    $this->routineReference = $routineReference;
  }
  
  public function getRoutineReference()
  {
    return $this->routineReference;
  }
  
  public function setRoutineType($routineType)
  {
    $this->routineType = $routineType;
  }
  
  public function getRoutineType()
  {
    return $this->routineType;
  }
  
  public function setSecurityMode($securityMode)
  {
    $this->securityMode = $securityMode;
  }
  
  public function getSecurityMode()
  {
    return $this->securityMode;
  }
  
  public function setSparkOptions(SparkOptions $sparkOptions)
  {
    $this->sparkOptions = $sparkOptions;
  }
  
  public function getSparkOptions()
  {
    return $this->sparkOptions;
  }
  
  public function setStrictMode($strictMode)
  {
    $this->strictMode = $strictMode;
  }
  
  public function getStrictMode()
  {
    return $this->strictMode;
  }
}


class_alias(Routine::class, 'Google_Service_Bigquery_Routine');
