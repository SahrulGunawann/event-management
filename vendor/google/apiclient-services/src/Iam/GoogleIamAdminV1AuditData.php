<?php


namespace Google\Service\Iam;

class GoogleIamAdminV1AuditData extends \Google\Model
{
  protected $permissionDeltaType = GoogleIamAdminV1AuditDataPermissionDelta::class;
  protected $permissionDeltaDataType = '';

  
  public function setPermissionDelta(GoogleIamAdminV1AuditDataPermissionDelta $permissionDelta)
  {
    $this->permissionDelta = $permissionDelta;
  }
  
  public function getPermissionDelta()
  {
    return $this->permissionDelta;
  }
}


class_alias(GoogleIamAdminV1AuditData::class, 'Google_Service_Iam_GoogleIamAdminV1AuditData');
