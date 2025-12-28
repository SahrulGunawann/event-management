<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaDataMonitoringPermissionResult extends \Google\Model
{
  protected $metadataType = GoogleChecksReportV1alphaDataMonitoringResultMetadata::class;
  protected $metadataDataType = '';
  protected $permissionType = GoogleChecksReportV1alphaPermission::class;
  protected $permissionDataType = '';

  
  public function setMetadata(GoogleChecksReportV1alphaDataMonitoringResultMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setPermission(GoogleChecksReportV1alphaPermission $permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
}


class_alias(GoogleChecksReportV1alphaDataMonitoringPermissionResult::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaDataMonitoringPermissionResult');
