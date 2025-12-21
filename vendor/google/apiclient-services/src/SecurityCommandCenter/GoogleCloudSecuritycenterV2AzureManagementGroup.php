<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2AzureManagementGroup extends \Google\Model
{
  
  public $displayName;
  
  public $id;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(GoogleCloudSecuritycenterV2AzureManagementGroup::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2AzureManagementGroup');
