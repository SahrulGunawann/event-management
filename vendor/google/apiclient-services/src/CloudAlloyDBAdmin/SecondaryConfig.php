<?php


namespace Google\Service\CloudAlloyDBAdmin;

class SecondaryConfig extends \Google\Model
{
  
  public $primaryClusterName;

  
  public function setPrimaryClusterName($primaryClusterName)
  {
    $this->primaryClusterName = $primaryClusterName;
  }
  
  public function getPrimaryClusterName()
  {
    return $this->primaryClusterName;
  }
}


class_alias(SecondaryConfig::class, 'Google_Service_CloudAlloyDBAdmin_SecondaryConfig');
