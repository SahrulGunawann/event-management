<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaDataMonitoring extends \Google\Collection
{
  protected $collection_key = 'sdks';
  protected $dataTypesType = GoogleChecksReportV1alphaDataMonitoringDataTypeResult::class;
  protected $dataTypesDataType = 'array';
  protected $endpointsType = GoogleChecksReportV1alphaDataMonitoringEndpointResult::class;
  protected $endpointsDataType = 'array';
  protected $permissionsType = GoogleChecksReportV1alphaDataMonitoringPermissionResult::class;
  protected $permissionsDataType = 'array';
  protected $sdksType = GoogleChecksReportV1alphaDataMonitoringSdkResult::class;
  protected $sdksDataType = 'array';

  
  public function setDataTypes($dataTypes)
  {
    $this->dataTypes = $dataTypes;
  }
  
  public function getDataTypes()
  {
    return $this->dataTypes;
  }
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setSdks($sdks)
  {
    $this->sdks = $sdks;
  }
  
  public function getSdks()
  {
    return $this->sdks;
  }
}


class_alias(GoogleChecksReportV1alphaDataMonitoring::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaDataMonitoring');
