<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityReport extends \Google\Model
{
  
  public $created;
  
  public $displayName;
  
  public $envgroupHostname;
  
  public $error;
  
  public $executionTime;
  protected $queryParamsType = GoogleCloudApigeeV1SecurityReportMetadata::class;
  protected $queryParamsDataType = '';
  
  public $reportDefinitionId;
  protected $resultType = GoogleCloudApigeeV1SecurityReportResultMetadata::class;
  protected $resultDataType = '';
  
  public $resultFileSize;
  
  public $resultRows;
  
  public $self;
  
  public $state;
  
  public $updated;

  
  public function setCreated($created)
  {
    $this->created = $created;
  }
  
  public function getCreated()
  {
    return $this->created;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnvgroupHostname($envgroupHostname)
  {
    $this->envgroupHostname = $envgroupHostname;
  }
  
  public function getEnvgroupHostname()
  {
    return $this->envgroupHostname;
  }
  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setExecutionTime($executionTime)
  {
    $this->executionTime = $executionTime;
  }
  
  public function getExecutionTime()
  {
    return $this->executionTime;
  }
  
  public function setQueryParams(GoogleCloudApigeeV1SecurityReportMetadata $queryParams)
  {
    $this->queryParams = $queryParams;
  }
  
  public function getQueryParams()
  {
    return $this->queryParams;
  }
  
  public function setReportDefinitionId($reportDefinitionId)
  {
    $this->reportDefinitionId = $reportDefinitionId;
  }
  
  public function getReportDefinitionId()
  {
    return $this->reportDefinitionId;
  }
  
  public function setResult(GoogleCloudApigeeV1SecurityReportResultMetadata $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setResultFileSize($resultFileSize)
  {
    $this->resultFileSize = $resultFileSize;
  }
  
  public function getResultFileSize()
  {
    return $this->resultFileSize;
  }
  
  public function setResultRows($resultRows)
  {
    $this->resultRows = $resultRows;
  }
  
  public function getResultRows()
  {
    return $this->resultRows;
  }
  
  public function setSelf($self)
  {
    $this->self = $self;
  }
  
  public function getSelf()
  {
    return $this->self;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdated($updated)
  {
    $this->updated = $updated;
  }
  
  public function getUpdated()
  {
    return $this->updated;
  }
}


class_alias(GoogleCloudApigeeV1SecurityReport::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityReport');
