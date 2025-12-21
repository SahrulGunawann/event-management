<?php


namespace Google\Service\DatabaseMigrationService;

class DatabaseInstanceEntity extends \Google\Model
{
  
  public $customFeatures;

  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
  }
}


class_alias(DatabaseInstanceEntity::class, 'Google_Service_DatabaseMigrationService_DatabaseInstanceEntity');
