<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1OperationDetails extends \Google\Model
{
  
  public $deprecated;
  
  public $description;
  protected $documentationType = GoogleCloudApihubV1Documentation::class;
  protected $documentationDataType = '';
  protected $httpOperationType = GoogleCloudApihubV1HttpOperation::class;
  protected $httpOperationDataType = '';
  protected $mcpToolType = GoogleCloudApihubV1McpTool::class;
  protected $mcpToolDataType = '';

  
  public function setDeprecated($deprecated)
  {
    $this->deprecated = $deprecated;
  }
  
  public function getDeprecated()
  {
    return $this->deprecated;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDocumentation(GoogleCloudApihubV1Documentation $documentation)
  {
    $this->documentation = $documentation;
  }
  
  public function getDocumentation()
  {
    return $this->documentation;
  }
  
  public function setHttpOperation(GoogleCloudApihubV1HttpOperation $httpOperation)
  {
    $this->httpOperation = $httpOperation;
  }
  
  public function getHttpOperation()
  {
    return $this->httpOperation;
  }
  
  public function setMcpTool(GoogleCloudApihubV1McpTool $mcpTool)
  {
    $this->mcpTool = $mcpTool;
  }
  
  public function getMcpTool()
  {
    return $this->mcpTool;
  }
}


class_alias(GoogleCloudApihubV1OperationDetails::class, 'Google_Service_APIhub_GoogleCloudApihubV1OperationDetails');
