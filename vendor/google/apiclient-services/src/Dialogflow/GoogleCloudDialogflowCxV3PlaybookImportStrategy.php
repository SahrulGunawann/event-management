<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3PlaybookImportStrategy extends \Google\Model
{
  
  public const MAIN_PLAYBOOK_IMPORT_STRATEGY_IMPORT_STRATEGY_UNSPECIFIED = 'IMPORT_STRATEGY_UNSPECIFIED';
  
  public const MAIN_PLAYBOOK_IMPORT_STRATEGY_IMPORT_STRATEGY_CREATE_NEW = 'IMPORT_STRATEGY_CREATE_NEW';
  
  public const MAIN_PLAYBOOK_IMPORT_STRATEGY_IMPORT_STRATEGY_REPLACE = 'IMPORT_STRATEGY_REPLACE';
  
  public const MAIN_PLAYBOOK_IMPORT_STRATEGY_IMPORT_STRATEGY_KEEP = 'IMPORT_STRATEGY_KEEP';
  
  public const MAIN_PLAYBOOK_IMPORT_STRATEGY_IMPORT_STRATEGY_MERGE = 'IMPORT_STRATEGY_MERGE';
  
  public const MAIN_PLAYBOOK_IMPORT_STRATEGY_IMPORT_STRATEGY_THROW_ERROR = 'IMPORT_STRATEGY_THROW_ERROR';
  
  public const NESTED_RESOURCE_IMPORT_STRATEGY_IMPORT_STRATEGY_UNSPECIFIED = 'IMPORT_STRATEGY_UNSPECIFIED';
  
  public const NESTED_RESOURCE_IMPORT_STRATEGY_IMPORT_STRATEGY_CREATE_NEW = 'IMPORT_STRATEGY_CREATE_NEW';
  
  public const NESTED_RESOURCE_IMPORT_STRATEGY_IMPORT_STRATEGY_REPLACE = 'IMPORT_STRATEGY_REPLACE';
  
  public const NESTED_RESOURCE_IMPORT_STRATEGY_IMPORT_STRATEGY_KEEP = 'IMPORT_STRATEGY_KEEP';
  
  public const NESTED_RESOURCE_IMPORT_STRATEGY_IMPORT_STRATEGY_MERGE = 'IMPORT_STRATEGY_MERGE';
  
  public const NESTED_RESOURCE_IMPORT_STRATEGY_IMPORT_STRATEGY_THROW_ERROR = 'IMPORT_STRATEGY_THROW_ERROR';
  
  public const TOOL_IMPORT_STRATEGY_IMPORT_STRATEGY_UNSPECIFIED = 'IMPORT_STRATEGY_UNSPECIFIED';
  
  public const TOOL_IMPORT_STRATEGY_IMPORT_STRATEGY_CREATE_NEW = 'IMPORT_STRATEGY_CREATE_NEW';
  
  public const TOOL_IMPORT_STRATEGY_IMPORT_STRATEGY_REPLACE = 'IMPORT_STRATEGY_REPLACE';
  
  public const TOOL_IMPORT_STRATEGY_IMPORT_STRATEGY_KEEP = 'IMPORT_STRATEGY_KEEP';
  
  public const TOOL_IMPORT_STRATEGY_IMPORT_STRATEGY_MERGE = 'IMPORT_STRATEGY_MERGE';
  
  public const TOOL_IMPORT_STRATEGY_IMPORT_STRATEGY_THROW_ERROR = 'IMPORT_STRATEGY_THROW_ERROR';
  
  public $mainPlaybookImportStrategy;
  
  public $nestedResourceImportStrategy;
  
  public $toolImportStrategy;

  
  public function setMainPlaybookImportStrategy($mainPlaybookImportStrategy)
  {
    $this->mainPlaybookImportStrategy = $mainPlaybookImportStrategy;
  }
  
  public function getMainPlaybookImportStrategy()
  {
    return $this->mainPlaybookImportStrategy;
  }
  
  public function setNestedResourceImportStrategy($nestedResourceImportStrategy)
  {
    $this->nestedResourceImportStrategy = $nestedResourceImportStrategy;
  }
  
  public function getNestedResourceImportStrategy()
  {
    return $this->nestedResourceImportStrategy;
  }
  
  public function setToolImportStrategy($toolImportStrategy)
  {
    $this->toolImportStrategy = $toolImportStrategy;
  }
  
  public function getToolImportStrategy()
  {
    return $this->toolImportStrategy;
  }
}


class_alias(GoogleCloudDialogflowCxV3PlaybookImportStrategy::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3PlaybookImportStrategy');
