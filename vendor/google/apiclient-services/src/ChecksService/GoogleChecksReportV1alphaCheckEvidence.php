<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaCheckEvidence extends \Google\Collection
{
  protected $collection_key = 'sdks';
  protected $dataSecurityType = GoogleChecksReportV1alphaCheckDataSecurityEvidence::class;
  protected $dataSecurityDataType = '';
  protected $dataTypesType = GoogleChecksReportV1alphaCheckDataTypeEvidence::class;
  protected $dataTypesDataType = 'array';
  protected $endpointRestrictionViolationsType = GoogleChecksReportV1alphaCheckEndpointRestrictionViolationEvidence::class;
  protected $endpointRestrictionViolationsDataType = 'array';
  protected $endpointsType = GoogleChecksReportV1alphaCheckEndpointEvidence::class;
  protected $endpointsDataType = 'array';
  protected $permissionRestrictionViolationsType = GoogleChecksReportV1alphaCheckPermissionRestrictionViolationEvidence::class;
  protected $permissionRestrictionViolationsDataType = 'array';
  protected $permissionsType = GoogleChecksReportV1alphaCheckPermissionEvidence::class;
  protected $permissionsDataType = 'array';
  protected $privacyPolicyTextsType = GoogleChecksReportV1alphaCheckPrivacyPolicyTextEvidence::class;
  protected $privacyPolicyTextsDataType = 'array';
  protected $sdkIssuesType = GoogleChecksReportV1alphaCheckSdkIssueEvidence::class;
  protected $sdkIssuesDataType = 'array';
  protected $sdkRestrictionViolationsType = GoogleChecksReportV1alphaCheckSdkRestrictionViolationEvidence::class;
  protected $sdkRestrictionViolationsDataType = 'array';
  protected $sdksType = GoogleChecksReportV1alphaCheckSdkEvidence::class;
  protected $sdksDataType = 'array';

  
  public function setDataSecurity(GoogleChecksReportV1alphaCheckDataSecurityEvidence $dataSecurity)
  {
    $this->dataSecurity = $dataSecurity;
  }
  
  public function getDataSecurity()
  {
    return $this->dataSecurity;
  }
  
  public function setDataTypes($dataTypes)
  {
    $this->dataTypes = $dataTypes;
  }
  
  public function getDataTypes()
  {
    return $this->dataTypes;
  }
  
  public function setEndpointRestrictionViolations($endpointRestrictionViolations)
  {
    $this->endpointRestrictionViolations = $endpointRestrictionViolations;
  }
  
  public function getEndpointRestrictionViolations()
  {
    return $this->endpointRestrictionViolations;
  }
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setPermissionRestrictionViolations($permissionRestrictionViolations)
  {
    $this->permissionRestrictionViolations = $permissionRestrictionViolations;
  }
  
  public function getPermissionRestrictionViolations()
  {
    return $this->permissionRestrictionViolations;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setPrivacyPolicyTexts($privacyPolicyTexts)
  {
    $this->privacyPolicyTexts = $privacyPolicyTexts;
  }
  
  public function getPrivacyPolicyTexts()
  {
    return $this->privacyPolicyTexts;
  }
  
  public function setSdkIssues($sdkIssues)
  {
    $this->sdkIssues = $sdkIssues;
  }
  
  public function getSdkIssues()
  {
    return $this->sdkIssues;
  }
  
  public function setSdkRestrictionViolations($sdkRestrictionViolations)
  {
    $this->sdkRestrictionViolations = $sdkRestrictionViolations;
  }
  
  public function getSdkRestrictionViolations()
  {
    return $this->sdkRestrictionViolations;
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


class_alias(GoogleChecksReportV1alphaCheckEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaCheckEvidence');
