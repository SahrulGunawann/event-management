<?php


namespace Google\Service\DatabaseMigrationService;

class SourceObjectConfig extends \Google\Model
{
  protected $objectIdentifierType = SourceObjectIdentifier::class;
  protected $objectIdentifierDataType = '';

  
  public function setObjectIdentifier(SourceObjectIdentifier $objectIdentifier)
  {
    $this->objectIdentifier = $objectIdentifier;
  }
  
  public function getObjectIdentifier()
  {
    return $this->objectIdentifier;
  }
}


class_alias(SourceObjectConfig::class, 'Google_Service_DatabaseMigrationService_SourceObjectConfig');
