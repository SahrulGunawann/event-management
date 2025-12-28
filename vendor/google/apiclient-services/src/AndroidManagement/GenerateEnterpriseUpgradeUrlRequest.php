<?php


namespace Google\Service\AndroidManagement;

class GenerateEnterpriseUpgradeUrlRequest extends \Google\Collection
{
  protected $collection_key = 'allowedDomains';
  
  public $adminEmail;
  
  public $allowedDomains;

  
  public function setAdminEmail($adminEmail)
  {
    $this->adminEmail = $adminEmail;
  }
  
  public function getAdminEmail()
  {
    return $this->adminEmail;
  }
  
  public function setAllowedDomains($allowedDomains)
  {
    $this->allowedDomains = $allowedDomains;
  }
  
  public function getAllowedDomains()
  {
    return $this->allowedDomains;
  }
}


class_alias(GenerateEnterpriseUpgradeUrlRequest::class, 'Google_Service_AndroidManagement_GenerateEnterpriseUpgradeUrlRequest');
