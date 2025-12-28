<?php


namespace Google\Service\DatabaseMigrationService;

class MultiEntityRename extends \Google\Model
{
  
  public const SOURCE_NAME_TRANSFORMATION_ENTITY_NAME_TRANSFORMATION_UNSPECIFIED = 'ENTITY_NAME_TRANSFORMATION_UNSPECIFIED';
  
  public const SOURCE_NAME_TRANSFORMATION_ENTITY_NAME_TRANSFORMATION_NO_TRANSFORMATION = 'ENTITY_NAME_TRANSFORMATION_NO_TRANSFORMATION';
  
  public const SOURCE_NAME_TRANSFORMATION_ENTITY_NAME_TRANSFORMATION_LOWER_CASE = 'ENTITY_NAME_TRANSFORMATION_LOWER_CASE';
  
  public const SOURCE_NAME_TRANSFORMATION_ENTITY_NAME_TRANSFORMATION_UPPER_CASE = 'ENTITY_NAME_TRANSFORMATION_UPPER_CASE';
  
  public const SOURCE_NAME_TRANSFORMATION_ENTITY_NAME_TRANSFORMATION_CAPITALIZED_CASE = 'ENTITY_NAME_TRANSFORMATION_CAPITALIZED_CASE';
  
  public $newNamePattern;
  
  public $sourceNameTransformation;

  
  public function setNewNamePattern($newNamePattern)
  {
    $this->newNamePattern = $newNamePattern;
  }
  
  public function getNewNamePattern()
  {
    return $this->newNamePattern;
  }
  
  public function setSourceNameTransformation($sourceNameTransformation)
  {
    $this->sourceNameTransformation = $sourceNameTransformation;
  }
  
  public function getSourceNameTransformation()
  {
    return $this->sourceNameTransformation;
  }
}


class_alias(MultiEntityRename::class, 'Google_Service_DatabaseMigrationService_MultiEntityRename');
