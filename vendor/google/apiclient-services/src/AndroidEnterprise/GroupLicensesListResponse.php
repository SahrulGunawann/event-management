<?php


namespace Google\Service\AndroidEnterprise;

class GroupLicensesListResponse extends \Google\Collection
{
  protected $collection_key = 'groupLicense';
  protected $groupLicenseType = GroupLicense::class;
  protected $groupLicenseDataType = 'array';

  
  public function setGroupLicense($groupLicense)
  {
    $this->groupLicense = $groupLicense;
  }
  
  public function getGroupLicense()
  {
    return $this->groupLicense;
  }
}


class_alias(GroupLicensesListResponse::class, 'Google_Service_AndroidEnterprise_GroupLicensesListResponse');
