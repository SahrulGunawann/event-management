<?php


namespace Google\Service\AndroidEnterprise;

class ProductsApproveRequest extends \Google\Model
{
  
  public const APPROVED_PERMISSIONS_currentPermissionsOnly = 'currentPermissionsOnly';
  
  public const APPROVED_PERMISSIONS_allPermissions = 'allPermissions';
  protected $approvalUrlInfoType = ApprovalUrlInfo::class;
  protected $approvalUrlInfoDataType = '';
  
  public $approvedPermissions;

  
  public function setApprovalUrlInfo(ApprovalUrlInfo $approvalUrlInfo)
  {
    $this->approvalUrlInfo = $approvalUrlInfo;
  }
  
  public function getApprovalUrlInfo()
  {
    return $this->approvalUrlInfo;
  }
  
  public function setApprovedPermissions($approvedPermissions)
  {
    $this->approvedPermissions = $approvedPermissions;
  }
  
  public function getApprovedPermissions()
  {
    return $this->approvedPermissions;
  }
}


class_alias(ProductsApproveRequest::class, 'Google_Service_AndroidEnterprise_ProductsApproveRequest');
