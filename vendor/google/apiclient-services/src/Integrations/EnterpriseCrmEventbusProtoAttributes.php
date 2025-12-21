<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoAttributes extends \Google\Collection
{
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  public const DATA_TYPE_EMAIL = 'EMAIL';
  public const DATA_TYPE_URL = 'URL';
  public const DATA_TYPE_CURRENCY = 'CURRENCY';
  public const DATA_TYPE_TIMESTAMP = 'TIMESTAMP';
  
  public const DATA_TYPE_DOMAIN_NAME = 'DOMAIN_NAME';
  public const SEARCHABLE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const SEARCHABLE_YES = 'YES';
  
  public const SEARCHABLE_NO = 'NO';
  protected $collection_key = 'taskVisibility';
  
  public $dataType;
  protected $defaultValueType = EnterpriseCrmEventbusProtoValueType::class;
  protected $defaultValueDataType = '';
  
  public $isRequired;
  
  public $isSearchable;
  protected $logSettingsType = EnterpriseCrmEventbusProtoLogSettings::class;
  protected $logSettingsDataType = '';
  
  public $masked;
  
  public $readOnly;
  
  public $searchable;
  
  public $taskVisibility;

  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setDefaultValue(EnterpriseCrmEventbusProtoValueType $defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setIsRequired($isRequired)
  {
    $this->isRequired = $isRequired;
  }
  
  public function getIsRequired()
  {
    return $this->isRequired;
  }
  
  public function setIsSearchable($isSearchable)
  {
    $this->isSearchable = $isSearchable;
  }
  
  public function getIsSearchable()
  {
    return $this->isSearchable;
  }
  
  public function setLogSettings(EnterpriseCrmEventbusProtoLogSettings $logSettings)
  {
    $this->logSettings = $logSettings;
  }
  
  public function getLogSettings()
  {
    return $this->logSettings;
  }
  
  public function setMasked($masked)
  {
    $this->masked = $masked;
  }
  
  public function getMasked()
  {
    return $this->masked;
  }
  
  public function setReadOnly($readOnly)
  {
    $this->readOnly = $readOnly;
  }
  
  public function getReadOnly()
  {
    return $this->readOnly;
  }
  
  public function setSearchable($searchable)
  {
    $this->searchable = $searchable;
  }
  
  public function getSearchable()
  {
    return $this->searchable;
  }
  
  public function setTaskVisibility($taskVisibility)
  {
    $this->taskVisibility = $taskVisibility;
  }
  
  public function getTaskVisibility()
  {
    return $this->taskVisibility;
  }
}


class_alias(EnterpriseCrmEventbusProtoAttributes::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoAttributes');
