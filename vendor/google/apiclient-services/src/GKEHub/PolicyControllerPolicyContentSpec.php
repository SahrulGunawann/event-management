<?php


namespace Google\Service\GKEHub;

class PolicyControllerPolicyContentSpec extends \Google\Model
{
  protected $bundlesType = PolicyControllerBundleInstallSpec::class;
  protected $bundlesDataType = 'map';
  protected $templateLibraryType = PolicyControllerTemplateLibraryConfig::class;
  protected $templateLibraryDataType = '';

  
  public function setBundles($bundles)
  {
    $this->bundles = $bundles;
  }
  
  public function getBundles()
  {
    return $this->bundles;
  }
  
  public function setTemplateLibrary(PolicyControllerTemplateLibraryConfig $templateLibrary)
  {
    $this->templateLibrary = $templateLibrary;
  }
  
  public function getTemplateLibrary()
  {
    return $this->templateLibrary;
  }
}


class_alias(PolicyControllerPolicyContentSpec::class, 'Google_Service_GKEHub_PolicyControllerPolicyContentSpec');
