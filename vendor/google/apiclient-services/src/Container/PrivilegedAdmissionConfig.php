<?php


namespace Google\Service\Container;

class PrivilegedAdmissionConfig extends \Google\Collection
{
  protected $collection_key = 'allowlistPaths';
  
  public $allowlistPaths;

  
  public function setAllowlistPaths($allowlistPaths)
  {
    $this->allowlistPaths = $allowlistPaths;
  }
  
  public function getAllowlistPaths()
  {
    return $this->allowlistPaths;
  }
}


class_alias(PrivilegedAdmissionConfig::class, 'Google_Service_Container_PrivilegedAdmissionConfig');
