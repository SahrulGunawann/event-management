<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3Tool extends \Google\Model
{
  
  public const TOOL_TYPE_TOOL_TYPE_UNSPECIFIED = 'TOOL_TYPE_UNSPECIFIED';
  
  public const TOOL_TYPE_CUSTOMIZED_TOOL = 'CUSTOMIZED_TOOL';
  
  public const TOOL_TYPE_BUILTIN_TOOL = 'BUILTIN_TOOL';
  protected $dataStoreSpecType = GoogleCloudDialogflowCxV3ToolDataStoreTool::class;
  protected $dataStoreSpecDataType = '';
  
  public $description;
  
  public $displayName;
  protected $functionSpecType = GoogleCloudDialogflowCxV3ToolFunctionTool::class;
  protected $functionSpecDataType = '';
  
  public $name;
  protected $openApiSpecType = GoogleCloudDialogflowCxV3ToolOpenApiTool::class;
  protected $openApiSpecDataType = '';
  
  public $toolType;

  
  public function setDataStoreSpec(GoogleCloudDialogflowCxV3ToolDataStoreTool $dataStoreSpec)
  {
    $this->dataStoreSpec = $dataStoreSpec;
  }
  
  public function getDataStoreSpec()
  {
    return $this->dataStoreSpec;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFunctionSpec(GoogleCloudDialogflowCxV3ToolFunctionTool $functionSpec)
  {
    $this->functionSpec = $functionSpec;
  }
  
  public function getFunctionSpec()
  {
    return $this->functionSpec;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOpenApiSpec(GoogleCloudDialogflowCxV3ToolOpenApiTool $openApiSpec)
  {
    $this->openApiSpec = $openApiSpec;
  }
  
  public function getOpenApiSpec()
  {
    return $this->openApiSpec;
  }
  
  public function setToolType($toolType)
  {
    $this->toolType = $toolType;
  }
  
  public function getToolType()
  {
    return $this->toolType;
  }
}


class_alias(GoogleCloudDialogflowCxV3Tool::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3Tool');
