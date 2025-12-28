<?php


namespace Google\Service\DatabaseMigrationService;

class PackageEntity extends \Google\Model
{
  
  public $customFeatures;
  
  public $packageBody;
  
  public $packageSqlCode;

  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
  }
  
  public function setPackageBody($packageBody)
  {
    $this->packageBody = $packageBody;
  }
  
  public function getPackageBody()
  {
    return $this->packageBody;
  }
  
  public function setPackageSqlCode($packageSqlCode)
  {
    $this->packageSqlCode = $packageSqlCode;
  }
  
  public function getPackageSqlCode()
  {
    return $this->packageSqlCode;
  }
}


class_alias(PackageEntity::class, 'Google_Service_DatabaseMigrationService_PackageEntity');
