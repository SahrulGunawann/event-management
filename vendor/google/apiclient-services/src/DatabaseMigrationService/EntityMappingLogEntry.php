<?php


namespace Google\Service\DatabaseMigrationService;

class EntityMappingLogEntry extends \Google\Model
{
  
  public $mappingComment;
  
  public $ruleId;
  
  public $ruleRevisionId;

  
  public function setMappingComment($mappingComment)
  {
    $this->mappingComment = $mappingComment;
  }
  
  public function getMappingComment()
  {
    return $this->mappingComment;
  }
  
  public function setRuleId($ruleId)
  {
    $this->ruleId = $ruleId;
  }
  
  public function getRuleId()
  {
    return $this->ruleId;
  }
  
  public function setRuleRevisionId($ruleRevisionId)
  {
    $this->ruleRevisionId = $ruleRevisionId;
  }
  
  public function getRuleRevisionId()
  {
    return $this->ruleRevisionId;
  }
}


class_alias(EntityMappingLogEntry::class, 'Google_Service_DatabaseMigrationService_EntityMappingLogEntry');
