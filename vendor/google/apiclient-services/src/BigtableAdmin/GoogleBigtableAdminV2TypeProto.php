<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeProto extends \Google\Model
{
  
  public $messageName;
  
  public $schemaBundleId;

  
  public function setMessageName($messageName)
  {
    $this->messageName = $messageName;
  }
  
  public function getMessageName()
  {
    return $this->messageName;
  }
  
  public function setSchemaBundleId($schemaBundleId)
  {
    $this->schemaBundleId = $schemaBundleId;
  }
  
  public function getSchemaBundleId()
  {
    return $this->schemaBundleId;
  }
}


class_alias(GoogleBigtableAdminV2TypeProto::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeProto');
