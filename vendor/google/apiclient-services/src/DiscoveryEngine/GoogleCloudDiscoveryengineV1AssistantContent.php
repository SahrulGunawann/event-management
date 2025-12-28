<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantContent extends \Google\Model
{
  protected $codeExecutionResultType = GoogleCloudDiscoveryengineV1AssistantContentCodeExecutionResult::class;
  protected $codeExecutionResultDataType = '';
  protected $executableCodeType = GoogleCloudDiscoveryengineV1AssistantContentExecutableCode::class;
  protected $executableCodeDataType = '';
  protected $fileType = GoogleCloudDiscoveryengineV1AssistantContentFile::class;
  protected $fileDataType = '';
  protected $inlineDataType = GoogleCloudDiscoveryengineV1AssistantContentBlob::class;
  protected $inlineDataDataType = '';
  
  public $role;
  
  public $text;
  
  public $thought;

  
  public function setCodeExecutionResult(GoogleCloudDiscoveryengineV1AssistantContentCodeExecutionResult $codeExecutionResult)
  {
    $this->codeExecutionResult = $codeExecutionResult;
  }
  
  public function getCodeExecutionResult()
  {
    return $this->codeExecutionResult;
  }
  
  public function setExecutableCode(GoogleCloudDiscoveryengineV1AssistantContentExecutableCode $executableCode)
  {
    $this->executableCode = $executableCode;
  }
  
  public function getExecutableCode()
  {
    return $this->executableCode;
  }
  
  public function setFile(GoogleCloudDiscoveryengineV1AssistantContentFile $file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
  
  public function setInlineData(GoogleCloudDiscoveryengineV1AssistantContentBlob $inlineData)
  {
    $this->inlineData = $inlineData;
  }
  
  public function getInlineData()
  {
    return $this->inlineData;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setThought($thought)
  {
    $this->thought = $thought;
  }
  
  public function getThought()
  {
    return $this->thought;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AssistantContent::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantContent');
