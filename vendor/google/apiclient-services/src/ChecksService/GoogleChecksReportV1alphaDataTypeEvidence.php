<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaDataTypeEvidence extends \Google\Collection
{
  protected $collection_key = 'privacyPolicyTexts';
  protected $endpointsType = GoogleChecksReportV1alphaDataTypeEndpointEvidence::class;
  protected $endpointsDataType = 'array';
  protected $permissionsType = GoogleChecksReportV1alphaDataTypePermissionEvidence::class;
  protected $permissionsDataType = 'array';
  protected $privacyPolicyTextsType = GoogleChecksReportV1alphaDataTypePrivacyPolicyTextEvidence::class;
  protected $privacyPolicyTextsDataType = 'array';

  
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
  
  public function setPrivacyPolicyTexts($privacyPolicyTexts)
  {
    $this->privacyPolicyTexts = $privacyPolicyTexts;
  }
  
  public function getPrivacyPolicyTexts()
  {
    return $this->privacyPolicyTexts;
  }
}


class_alias(GoogleChecksReportV1alphaDataTypeEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaDataTypeEvidence');
