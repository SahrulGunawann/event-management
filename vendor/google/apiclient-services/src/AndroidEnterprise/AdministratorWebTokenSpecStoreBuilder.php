<?php


namespace Google\Service\AndroidEnterprise;

class AdministratorWebTokenSpecStoreBuilder extends \Google\Model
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


class_alias(AdministratorWebTokenSpecStoreBuilder::class, 'Google_Service_AndroidEnterprise_AdministratorWebTokenSpecStoreBuilder');
