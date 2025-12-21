<?php


namespace Google\Service\AndroidEnterprise;

class AdministratorWebTokenSpecPrivateApps extends \Google\Model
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


class_alias(AdministratorWebTokenSpecPrivateApps::class, 'Google_Service_AndroidEnterprise_AdministratorWebTokenSpecPrivateApps');
