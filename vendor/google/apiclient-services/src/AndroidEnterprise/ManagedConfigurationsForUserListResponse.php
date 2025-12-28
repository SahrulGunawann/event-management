<?php


namespace Google\Service\AndroidEnterprise;

class ManagedConfigurationsForUserListResponse extends \Google\Collection
{
  protected $collection_key = 'managedConfigurationForUser';
  protected $managedConfigurationForUserType = ManagedConfiguration::class;
  protected $managedConfigurationForUserDataType = 'array';

  
  public function setManagedConfigurationForUser($managedConfigurationForUser)
  {
    $this->managedConfigurationForUser = $managedConfigurationForUser;
  }
  
  public function getManagedConfigurationForUser()
  {
    return $this->managedConfigurationForUser;
  }
}


class_alias(ManagedConfigurationsForUserListResponse::class, 'Google_Service_AndroidEnterprise_ManagedConfigurationsForUserListResponse');
