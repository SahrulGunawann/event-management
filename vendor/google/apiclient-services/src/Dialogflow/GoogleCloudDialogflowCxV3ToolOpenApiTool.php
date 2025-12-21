<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolOpenApiTool extends \Google\Model
{
  protected $authenticationType = GoogleCloudDialogflowCxV3ToolAuthentication::class;
  protected $authenticationDataType = '';
  protected $serviceDirectoryConfigType = GoogleCloudDialogflowCxV3ToolServiceDirectoryConfig::class;
  protected $serviceDirectoryConfigDataType = '';
  
  public $textSchema;
  protected $tlsConfigType = GoogleCloudDialogflowCxV3ToolTLSConfig::class;
  protected $tlsConfigDataType = '';

  
  public function setAuthentication(GoogleCloudDialogflowCxV3ToolAuthentication $authentication)
  {
    $this->authentication = $authentication;
  }
  
  public function getAuthentication()
  {
    return $this->authentication;
  }
  
  public function setServiceDirectoryConfig(GoogleCloudDialogflowCxV3ToolServiceDirectoryConfig $serviceDirectoryConfig)
  {
    $this->serviceDirectoryConfig = $serviceDirectoryConfig;
  }
  
  public function getServiceDirectoryConfig()
  {
    return $this->serviceDirectoryConfig;
  }
  
  public function setTextSchema($textSchema)
  {
    $this->textSchema = $textSchema;
  }
  
  public function getTextSchema()
  {
    return $this->textSchema;
  }
  
  public function setTlsConfig(GoogleCloudDialogflowCxV3ToolTLSConfig $tlsConfig)
  {
    $this->tlsConfig = $tlsConfig;
  }
  
  public function getTlsConfig()
  {
    return $this->tlsConfig;
  }
}


class_alias(GoogleCloudDialogflowCxV3ToolOpenApiTool::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolOpenApiTool');
