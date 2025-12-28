<?php


namespace Google\Service\AndroidEnterprise;

class Install extends \Google\Model
{
  public const INSTALL_STATE_installed = 'installed';
  public const INSTALL_STATE_installPending = 'installPending';
  
  public $installState;
  
  public $productId;
  
  public $versionCode;

  
  public function setInstallState($installState)
  {
    $this->installState = $installState;
  }
  
  public function getInstallState()
  {
    return $this->installState;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setVersionCode($versionCode)
  {
    $this->versionCode = $versionCode;
  }
  
  public function getVersionCode()
  {
    return $this->versionCode;
  }
}


class_alias(Install::class, 'Google_Service_AndroidEnterprise_Install');
