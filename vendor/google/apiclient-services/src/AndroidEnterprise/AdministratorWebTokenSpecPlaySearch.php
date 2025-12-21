<?php


namespace Google\Service\AndroidEnterprise;

class AdministratorWebTokenSpecPlaySearch extends \Google\Model
{
  
  public $approveApps;
  
  public $enabled;

  
  public function setApproveApps($approveApps)
  {
    $this->approveApps = $approveApps;
  }
  
  public function getApproveApps()
  {
    return $this->approveApps;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(AdministratorWebTokenSpecPlaySearch::class, 'Google_Service_AndroidEnterprise_AdministratorWebTokenSpecPlaySearch');
