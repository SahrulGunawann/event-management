<?php


namespace Google\Service\WorkloadManager;

class ExecutionResult extends \Google\Collection
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TYPE_PASSED = 'TYPE_PASSED';
  
  public const TYPE_TYPE_VIOLATED = 'TYPE_VIOLATED';
  protected $collection_key = 'commands';
  protected $commandsType = Command::class;
  protected $commandsDataType = 'array';
  
  public $documentationUrl;
  protected $resourceType = WorkloadmanagerResource::class;
  protected $resourceDataType = '';
  
  public $rule;
  
  public $severity;
  
  public $type;
  protected $violationDetailsType = ViolationDetails::class;
  protected $violationDetailsDataType = '';
  
  public $violationMessage;

  
  public function setCommands($commands)
  {
    $this->commands = $commands;
  }
  
  public function getCommands()
  {
    return $this->commands;
  }
  
  public function setDocumentationUrl($documentationUrl)
  {
    $this->documentationUrl = $documentationUrl;
  }
  
  public function getDocumentationUrl()
  {
    return $this->documentationUrl;
  }
  
  public function setResource(WorkloadmanagerResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setRule($rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setViolationDetails(ViolationDetails $violationDetails)
  {
    $this->violationDetails = $violationDetails;
  }
  
  public function getViolationDetails()
  {
    return $this->violationDetails;
  }
  
  public function setViolationMessage($violationMessage)
  {
    $this->violationMessage = $violationMessage;
  }
  
  public function getViolationMessage()
  {
    return $this->violationMessage;
  }
}


class_alias(ExecutionResult::class, 'Google_Service_WorkloadManager_ExecutionResult');
