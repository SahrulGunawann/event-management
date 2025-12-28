<?php


namespace Google\Service\GKEHub;

class PolicyControllerBundleInstallSpec extends \Google\Collection
{
  protected $collection_key = 'exemptedNamespaces';
  
  public $exemptedNamespaces;

  
  public function setExemptedNamespaces($exemptedNamespaces)
  {
    $this->exemptedNamespaces = $exemptedNamespaces;
  }
  
  public function getExemptedNamespaces()
  {
    return $this->exemptedNamespaces;
  }
}


class_alias(PolicyControllerBundleInstallSpec::class, 'Google_Service_GKEHub_PolicyControllerBundleInstallSpec');
