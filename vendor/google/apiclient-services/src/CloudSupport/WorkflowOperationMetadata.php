<?php


namespace Google\Service\CloudSupport;

class WorkflowOperationMetadata extends \Google\Model
{
  
  public $namespace;
  
  public $operationAction;
  
  public $workflowOperationType;

  
  public function setNamespace($namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
  }
  
  public function setOperationAction($operationAction)
  {
    $this->operationAction = $operationAction;
  }
  
  public function getOperationAction()
  {
    return $this->operationAction;
  }
  
  public function setWorkflowOperationType($workflowOperationType)
  {
    $this->workflowOperationType = $workflowOperationType;
  }
  
  public function getWorkflowOperationType()
  {
    return $this->workflowOperationType;
  }
}


class_alias(WorkflowOperationMetadata::class, 'Google_Service_CloudSupport_WorkflowOperationMetadata');
