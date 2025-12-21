<?php


namespace Google\Service\Iam;

class AdminAuditData extends \Google\Model
{
  protected $permissionDeltaType = PermissionDelta::class;
  protected $permissionDeltaDataType = '';
  public $permissionDelta;

  
  public function setPermissionDelta(PermissionDelta $permissionDelta)
  {
    $this->permissionDelta = $permissionDelta;
  }
  
  public function getPermissionDelta()
  {
    return $this->permissionDelta;
  }
}


class_alias(AdminAuditData::class, 'Google_Service_Iam_AdminAuditData');
