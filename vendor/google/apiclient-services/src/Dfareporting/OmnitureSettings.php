<?php


namespace Google\Service\Dfareporting;

class OmnitureSettings extends \Google\Model
{
  
  public $omnitureCostDataEnabled;
  
  public $omnitureIntegrationEnabled;

  
  public function setOmnitureCostDataEnabled($omnitureCostDataEnabled)
  {
    $this->omnitureCostDataEnabled = $omnitureCostDataEnabled;
  }
  
  public function getOmnitureCostDataEnabled()
  {
    return $this->omnitureCostDataEnabled;
  }
  
  public function setOmnitureIntegrationEnabled($omnitureIntegrationEnabled)
  {
    $this->omnitureIntegrationEnabled = $omnitureIntegrationEnabled;
  }
  
  public function getOmnitureIntegrationEnabled()
  {
    return $this->omnitureIntegrationEnabled;
  }
}


class_alias(OmnitureSettings::class, 'Google_Service_Dfareporting_OmnitureSettings');
