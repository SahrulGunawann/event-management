<?php


namespace Google\Service\AndroidEnterprise;

class ProductPolicy extends \Google\Collection
{
  
  public const AUTO_UPDATE_MODE_autoUpdateModeUnspecified = 'autoUpdateModeUnspecified';
  
  public const AUTO_UPDATE_MODE_autoUpdateDefault = 'autoUpdateDefault';
  
  public const AUTO_UPDATE_MODE_autoUpdatePostponed = 'autoUpdatePostponed';
  
  public const AUTO_UPDATE_MODE_autoUpdateHighPriority = 'autoUpdateHighPriority';
  protected $collection_key = 'tracks';
  protected $autoInstallPolicyType = AutoInstallPolicy::class;
  protected $autoInstallPolicyDataType = '';
  
  public $autoUpdateMode;
  protected $enterpriseAuthenticationAppLinkConfigsType = EnterpriseAuthenticationAppLinkConfig::class;
  protected $enterpriseAuthenticationAppLinkConfigsDataType = 'array';
  protected $managedConfigurationType = ManagedConfiguration::class;
  protected $managedConfigurationDataType = '';
  
  public $productId;
  
  public $trackIds;
  
  public $tracks;

  
  public function setAutoInstallPolicy(AutoInstallPolicy $autoInstallPolicy)
  {
    $this->autoInstallPolicy = $autoInstallPolicy;
  }
  
  public function getAutoInstallPolicy()
  {
    return $this->autoInstallPolicy;
  }
  
  public function setAutoUpdateMode($autoUpdateMode)
  {
    $this->autoUpdateMode = $autoUpdateMode;
  }
  
  public function getAutoUpdateMode()
  {
    return $this->autoUpdateMode;
  }
  
  public function setEnterpriseAuthenticationAppLinkConfigs($enterpriseAuthenticationAppLinkConfigs)
  {
    $this->enterpriseAuthenticationAppLinkConfigs = $enterpriseAuthenticationAppLinkConfigs;
  }
  
  public function getEnterpriseAuthenticationAppLinkConfigs()
  {
    return $this->enterpriseAuthenticationAppLinkConfigs;
  }
  
  public function setManagedConfiguration(ManagedConfiguration $managedConfiguration)
  {
    $this->managedConfiguration = $managedConfiguration;
  }
  
  public function getManagedConfiguration()
  {
    return $this->managedConfiguration;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setTrackIds($trackIds)
  {
    $this->trackIds = $trackIds;
  }
  
  public function getTrackIds()
  {
    return $this->trackIds;
  }
  
  public function setTracks($tracks)
  {
    $this->tracks = $tracks;
  }
  
  public function getTracks()
  {
    return $this->tracks;
  }
}


class_alias(ProductPolicy::class, 'Google_Service_AndroidEnterprise_ProductPolicy');
