<?php


namespace Google\Service\DatabaseMigrationService;

class RulesFile extends \Google\Model
{
  
  public $rulesContent;
  
  public $rulesSourceFilename;

  
  public function setRulesContent($rulesContent)
  {
    $this->rulesContent = $rulesContent;
  }
  
  public function getRulesContent()
  {
    return $this->rulesContent;
  }
  
  public function setRulesSourceFilename($rulesSourceFilename)
  {
    $this->rulesSourceFilename = $rulesSourceFilename;
  }
  
  public function getRulesSourceFilename()
  {
    return $this->rulesSourceFilename;
  }
}


class_alias(RulesFile::class, 'Google_Service_DatabaseMigrationService_RulesFile');
