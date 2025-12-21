<?php


namespace Google\Service\DatabaseMigrationService;

class SchemaEntity extends \Google\Model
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


class_alias(SchemaEntity::class, 'Google_Service_DatabaseMigrationService_SchemaEntity');
