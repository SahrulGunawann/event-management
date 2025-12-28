<?php


namespace Google\Service\Dataflow;

class ParameterMetadata extends \Google\Collection
{
  
  public const PARAM_TYPE_DEFAULT = 'DEFAULT';
  
  public const PARAM_TYPE_TEXT = 'TEXT';
  
  public const PARAM_TYPE_GCS_READ_BUCKET = 'GCS_READ_BUCKET';
  
  public const PARAM_TYPE_GCS_WRITE_BUCKET = 'GCS_WRITE_BUCKET';
  
  public const PARAM_TYPE_GCS_READ_FILE = 'GCS_READ_FILE';
  
  public const PARAM_TYPE_GCS_WRITE_FILE = 'GCS_WRITE_FILE';
  
  public const PARAM_TYPE_GCS_READ_FOLDER = 'GCS_READ_FOLDER';
  
  public const PARAM_TYPE_GCS_WRITE_FOLDER = 'GCS_WRITE_FOLDER';
  
  public const PARAM_TYPE_PUBSUB_TOPIC = 'PUBSUB_TOPIC';
  
  public const PARAM_TYPE_PUBSUB_SUBSCRIPTION = 'PUBSUB_SUBSCRIPTION';
  
  public const PARAM_TYPE_BIGQUERY_TABLE = 'BIGQUERY_TABLE';
  
  public const PARAM_TYPE_JAVASCRIPT_UDF_FILE = 'JAVASCRIPT_UDF_FILE';
  
  public const PARAM_TYPE_SERVICE_ACCOUNT = 'SERVICE_ACCOUNT';
  
  public const PARAM_TYPE_MACHINE_TYPE = 'MACHINE_TYPE';
  
  public const PARAM_TYPE_KMS_KEY_NAME = 'KMS_KEY_NAME';
  
  public const PARAM_TYPE_WORKER_REGION = 'WORKER_REGION';
  
  public const PARAM_TYPE_WORKER_ZONE = 'WORKER_ZONE';
  
  public const PARAM_TYPE_BOOLEAN = 'BOOLEAN';
  
  public const PARAM_TYPE_ENUM = 'ENUM';
  
  public const PARAM_TYPE_NUMBER = 'NUMBER';
  
  public const PARAM_TYPE_KAFKA_TOPIC = 'KAFKA_TOPIC';
  
  public const PARAM_TYPE_KAFKA_READ_TOPIC = 'KAFKA_READ_TOPIC';
  
  public const PARAM_TYPE_KAFKA_WRITE_TOPIC = 'KAFKA_WRITE_TOPIC';
  protected $collection_key = 'regexes';
  
  public $customMetadata;
  
  public $defaultValue;
  protected $enumOptionsType = ParameterMetadataEnumOption::class;
  protected $enumOptionsDataType = 'array';
  
  public $groupName;
  
  public $helpText;
  
  public $hiddenUi;
  
  public $isOptional;
  
  public $label;
  
  public $name;
  
  public $paramType;
  
  public $parentName;
  
  public $parentTriggerValues;
  
  public $regexes;

  
  public function setCustomMetadata($customMetadata)
  {
    $this->customMetadata = $customMetadata;
  }
  
  public function getCustomMetadata()
  {
    return $this->customMetadata;
  }
  
  public function setDefaultValue($defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setEnumOptions($enumOptions)
  {
    $this->enumOptions = $enumOptions;
  }
  
  public function getEnumOptions()
  {
    return $this->enumOptions;
  }
  
  public function setGroupName($groupName)
  {
    $this->groupName = $groupName;
  }
  
  public function getGroupName()
  {
    return $this->groupName;
  }
  
  public function setHelpText($helpText)
  {
    $this->helpText = $helpText;
  }
  
  public function getHelpText()
  {
    return $this->helpText;
  }
  
  public function setHiddenUi($hiddenUi)
  {
    $this->hiddenUi = $hiddenUi;
  }
  
  public function getHiddenUi()
  {
    return $this->hiddenUi;
  }
  
  public function setIsOptional($isOptional)
  {
    $this->isOptional = $isOptional;
  }
  
  public function getIsOptional()
  {
    return $this->isOptional;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParamType($paramType)
  {
    $this->paramType = $paramType;
  }
  
  public function getParamType()
  {
    return $this->paramType;
  }
  
  public function setParentName($parentName)
  {
    $this->parentName = $parentName;
  }
  
  public function getParentName()
  {
    return $this->parentName;
  }
  
  public function setParentTriggerValues($parentTriggerValues)
  {
    $this->parentTriggerValues = $parentTriggerValues;
  }
  
  public function getParentTriggerValues()
  {
    return $this->parentTriggerValues;
  }
  
  public function setRegexes($regexes)
  {
    $this->regexes = $regexes;
  }
  
  public function getRegexes()
  {
    return $this->regexes;
  }
}


class_alias(ParameterMetadata::class, 'Google_Service_Dataflow_ParameterMetadata');
