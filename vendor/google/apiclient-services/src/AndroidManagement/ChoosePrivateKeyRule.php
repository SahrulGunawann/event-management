<?php


namespace Google\Service\AndroidManagement;

class ChoosePrivateKeyRule extends \Google\Collection
{
  protected $collection_key = 'packageNames';
  
  public $packageNames;
  
  public $privateKeyAlias;
  
  public $urlPattern;

  
  public function setPackageNames($packageNames)
  {
    $this->packageNames = $packageNames;
  }
  
  public function getPackageNames()
  {
    return $this->packageNames;
  }
  
  public function setPrivateKeyAlias($privateKeyAlias)
  {
    $this->privateKeyAlias = $privateKeyAlias;
  }
  
  public function getPrivateKeyAlias()
  {
    return $this->privateKeyAlias;
  }
  
  public function setUrlPattern($urlPattern)
  {
    $this->urlPattern = $urlPattern;
  }
  
  public function getUrlPattern()
  {
    return $this->urlPattern;
  }
}


class_alias(ChoosePrivateKeyRule::class, 'Google_Service_AndroidManagement_ChoosePrivateKeyRule');
