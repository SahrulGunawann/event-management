<?php


namespace Google\Service\DatabaseMigrationService;

class LookupMigrationJobObjectRequest extends \Google\Model
{
  protected $sourceObjectIdentifierType = SourceObjectIdentifier::class;
  protected $sourceObjectIdentifierDataType = '';

  
  public function setSourceObjectIdentifier(SourceObjectIdentifier $sourceObjectIdentifier)
  {
    $this->sourceObjectIdentifier = $sourceObjectIdentifier;
  }
  
  public function getSourceObjectIdentifier()
  {
    return $this->sourceObjectIdentifier;
  }
}


class_alias(LookupMigrationJobObjectRequest::class, 'Google_Service_DatabaseMigrationService_LookupMigrationJobObjectRequest');
