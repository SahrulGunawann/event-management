<?php


namespace Google\Service\CloudSearch;

class SourceScoringConfig extends \Google\Model
{
  public const SOURCE_IMPORTANCE_DEFAULT = 'DEFAULT';
  public const SOURCE_IMPORTANCE_LOW = 'LOW';
  public const SOURCE_IMPORTANCE_HIGH = 'HIGH';
  
  public $sourceImportance;

  
  public function setSourceImportance($sourceImportance)
  {
    $this->sourceImportance = $sourceImportance;
  }
  
  public function getSourceImportance()
  {
    return $this->sourceImportance;
  }
}


class_alias(SourceScoringConfig::class, 'Google_Service_CloudSearch_SourceScoringConfig');
