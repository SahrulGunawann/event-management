<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaDataTypePermissionEvidence extends \Google\Model
{
  protected $permissionType = GoogleChecksReportV1alphaPermission::class;
  protected $permissionDataType = '';

  
  public function setPermission(GoogleChecksReportV1alphaPermission $permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
}


class_alias(GoogleChecksReportV1alphaDataTypePermissionEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaDataTypePermissionEvidence');
