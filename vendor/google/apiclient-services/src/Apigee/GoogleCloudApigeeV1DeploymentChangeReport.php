<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DeploymentChangeReport extends \Google\Collection
{
  protected $collection_key = 'routingConflicts';
  protected $routingChangesType = GoogleCloudApigeeV1DeploymentChangeReportRoutingChange::class;
  protected $routingChangesDataType = 'array';
  protected $routingConflictsType = GoogleCloudApigeeV1DeploymentChangeReportRoutingConflict::class;
  protected $routingConflictsDataType = 'array';
  protected $validationErrorsType = GoogleRpcPreconditionFailure::class;
  protected $validationErrorsDataType = '';

  
  public function setRoutingChanges($routingChanges)
  {
    $this->routingChanges = $routingChanges;
  }
  
  public function getRoutingChanges()
  {
    return $this->routingChanges;
  }
  
  public function setRoutingConflicts($routingConflicts)
  {
    $this->routingConflicts = $routingConflicts;
  }
  
  public function getRoutingConflicts()
  {
    return $this->routingConflicts;
  }
  
  public function setValidationErrors(GoogleRpcPreconditionFailure $validationErrors)
  {
    $this->validationErrors = $validationErrors;
  }
  
  public function getValidationErrors()
  {
    return $this->validationErrors;
  }
}


class_alias(GoogleCloudApigeeV1DeploymentChangeReport::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DeploymentChangeReport');
