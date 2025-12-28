<?php


namespace Google\Service\BigQueryDataTransfer;

class DataSource extends \Google\Collection
{
  
  public const AUTHORIZATION_TYPE_AUTHORIZATION_TYPE_UNSPECIFIED = 'AUTHORIZATION_TYPE_UNSPECIFIED';
  
  public const AUTHORIZATION_TYPE_AUTHORIZATION_CODE = 'AUTHORIZATION_CODE';
  
  public const AUTHORIZATION_TYPE_GOOGLE_PLUS_AUTHORIZATION_CODE = 'GOOGLE_PLUS_AUTHORIZATION_CODE';
  
  public const AUTHORIZATION_TYPE_FIRST_PARTY_OAUTH = 'FIRST_PARTY_OAUTH';
  
  public const DATA_REFRESH_TYPE_DATA_REFRESH_TYPE_UNSPECIFIED = 'DATA_REFRESH_TYPE_UNSPECIFIED';
  
  public const DATA_REFRESH_TYPE_SLIDING_WINDOW = 'SLIDING_WINDOW';
  
  public const DATA_REFRESH_TYPE_CUSTOM_SLIDING_WINDOW = 'CUSTOM_SLIDING_WINDOW';
  
  public const TRANSFER_TYPE_TRANSFER_TYPE_UNSPECIFIED = 'TRANSFER_TYPE_UNSPECIFIED';
  
  public const TRANSFER_TYPE_BATCH = 'BATCH';
  
  public const TRANSFER_TYPE_STREAMING = 'STREAMING';
  protected $collection_key = 'scopes';
  
  public $authorizationType;
  
  public $clientId;
  
  public $dataRefreshType;
  
  public $dataSourceId;
  
  public $defaultDataRefreshWindowDays;
  
  public $defaultSchedule;
  
  public $description;
  
  public $displayName;
  
  public $helpUrl;
  
  public $manualRunsDisabled;
  
  public $minimumScheduleInterval;
  
  public $name;
  protected $parametersType = DataSourceParameter::class;
  protected $parametersDataType = 'array';
  
  public $scopes;
  
  public $supportsCustomSchedule;
  
  public $supportsMultipleTransfers;
  
  public $transferType;
  
  public $updateDeadlineSeconds;

  
  public function setAuthorizationType($authorizationType)
  {
    $this->authorizationType = $authorizationType;
  }
  
  public function getAuthorizationType()
  {
    return $this->authorizationType;
  }
  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setDataRefreshType($dataRefreshType)
  {
    $this->dataRefreshType = $dataRefreshType;
  }
  
  public function getDataRefreshType()
  {
    return $this->dataRefreshType;
  }
  
  public function setDataSourceId($dataSourceId)
  {
    $this->dataSourceId = $dataSourceId;
  }
  
  public function getDataSourceId()
  {
    return $this->dataSourceId;
  }
  
  public function setDefaultDataRefreshWindowDays($defaultDataRefreshWindowDays)
  {
    $this->defaultDataRefreshWindowDays = $defaultDataRefreshWindowDays;
  }
  
  public function getDefaultDataRefreshWindowDays()
  {
    return $this->defaultDataRefreshWindowDays;
  }
  
  public function setDefaultSchedule($defaultSchedule)
  {
    $this->defaultSchedule = $defaultSchedule;
  }
  
  public function getDefaultSchedule()
  {
    return $this->defaultSchedule;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHelpUrl($helpUrl)
  {
    $this->helpUrl = $helpUrl;
  }
  
  public function getHelpUrl()
  {
    return $this->helpUrl;
  }
  
  public function setManualRunsDisabled($manualRunsDisabled)
  {
    $this->manualRunsDisabled = $manualRunsDisabled;
  }
  
  public function getManualRunsDisabled()
  {
    return $this->manualRunsDisabled;
  }
  
  public function setMinimumScheduleInterval($minimumScheduleInterval)
  {
    $this->minimumScheduleInterval = $minimumScheduleInterval;
  }
  
  public function getMinimumScheduleInterval()
  {
    return $this->minimumScheduleInterval;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
  
  public function setSupportsCustomSchedule($supportsCustomSchedule)
  {
    $this->supportsCustomSchedule = $supportsCustomSchedule;
  }
  
  public function getSupportsCustomSchedule()
  {
    return $this->supportsCustomSchedule;
  }
  
  public function setSupportsMultipleTransfers($supportsMultipleTransfers)
  {
    $this->supportsMultipleTransfers = $supportsMultipleTransfers;
  }
  
  public function getSupportsMultipleTransfers()
  {
    return $this->supportsMultipleTransfers;
  }
  
  public function setTransferType($transferType)
  {
    $this->transferType = $transferType;
  }
  
  public function getTransferType()
  {
    return $this->transferType;
  }
  
  public function setUpdateDeadlineSeconds($updateDeadlineSeconds)
  {
    $this->updateDeadlineSeconds = $updateDeadlineSeconds;
  }
  
  public function getUpdateDeadlineSeconds()
  {
    return $this->updateDeadlineSeconds;
  }
}


class_alias(DataSource::class, 'Google_Service_BigQueryDataTransfer_DataSource');
