<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaCheckPermissionRestrictionViolationEvidence extends \Google\Collection
{
  protected $collection_key = 'permissionDetails';
  protected $permissionDetailsType = GoogleChecksReportV1alphaCheckPermissionRestrictionViolationEvidencePermissionDetails::class;
  protected $permissionDetailsDataType = 'array';

  
  public function setPermissionDetails($permissionDetails)
  {
    $this->permissionDetails = $permissionDetails;
  }
  
  public function getPermissionDetails()
  {
    return $this->permissionDetails;
  }
}


class_alias(GoogleChecksReportV1alphaCheckPermissionRestrictionViolationEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaCheckPermissionRestrictionViolationEvidence');
