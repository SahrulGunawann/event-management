<?php


namespace Google\Service\AndroidEnterprise;

class InstallsListResponse extends \Google\Collection
{
  protected $collection_key = 'install';
  protected $installType = Install::class;
  protected $installDataType = 'array';

  
  public function setInstall($install)
  {
    $this->install = $install;
  }
  
  public function getInstall()
  {
    return $this->install;
  }
}


class_alias(InstallsListResponse::class, 'Google_Service_AndroidEnterprise_InstallsListResponse');
