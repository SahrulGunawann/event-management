<?php


namespace Google\Service\AndroidEnterprise;

class AdministratorWebTokenSpecManagedConfigurations extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(AdministratorWebTokenSpecManagedConfigurations::class, 'Google_Service_AndroidEnterprise_AdministratorWebTokenSpecManagedConfigurations');
