<?php


namespace Google\Service\DatabaseMigrationService;

class ListMappingRulesResponse extends \Google\Collection
{
  protected $collection_key = 'mappingRules';
  protected $mappingRulesType = MappingRule::class;
  protected $mappingRulesDataType = 'array';
  
  public $nextPageToken;

  
  public function setMappingRules($mappingRules)
  {
    $this->mappingRules = $mappingRules;
  }
  
  public function getMappingRules()
  {
    return $this->mappingRules;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListMappingRulesResponse::class, 'Google_Service_DatabaseMigrationService_ListMappingRulesResponse');
