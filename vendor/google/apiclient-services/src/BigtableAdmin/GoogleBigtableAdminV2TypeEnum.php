<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeEnum extends \Google\Model
{
  
  public $enumName;
  
  public $schemaBundleId;

  
  public function setEnumName($enumName)
  {
    $this->enumName = $enumName;
  }
  
  public function getEnumName()
  {
    return $this->enumName;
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


class_alias(GoogleBigtableAdminV2TypeEnum::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeEnum');
