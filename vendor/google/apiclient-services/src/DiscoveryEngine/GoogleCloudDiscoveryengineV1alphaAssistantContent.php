<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaAssistantContent extends \Google\Model
{
  protected $codeExecutionResultType = GoogleCloudDiscoveryengineV1alphaAssistantContentCodeExecutionResult::class;
  protected $codeExecutionResultDataType = '';
  protected $executableCodeType = GoogleCloudDiscoveryengineV1alphaAssistantContentExecutableCode::class;
  protected $executableCodeDataType = '';
  protected $fileType = GoogleCloudDiscoveryengineV1alphaAssistantContentFile::class;
  protected $fileDataType = '';
  protected $inlineDataType = GoogleCloudDiscoveryengineV1alphaAssistantContentBlob::class;
  protected $inlineDataDataType = '';
  
  public $role;
  
  public $text;
  
  public $thought;

  
  public function setCodeExecutionResult(GoogleCloudDiscoveryengineV1alphaAssistantContentCodeExecutionResult $codeExecutionResult)
  {
    $this->codeExecutionResult = $codeExecutionResult;
  }
  
  public function getCodeExecutionResult()
  {
    return $this->codeExecutionResult;
  }
  
  public function setExecutableCode(GoogleCloudDiscoveryengineV1alphaAssistantContentExecutableCode $executableCode)
  {
    $this->executableCode = $executableCode;
  }
  
  public function getExecutableCode()
  {
    return $this->executableCode;
  }
  
  public function setFile(GoogleCloudDiscoveryengineV1alphaAssistantContentFile $file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
  
  public function setInlineData(GoogleCloudDiscoveryengineV1alphaAssistantContentBlob $inlineData)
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


class_alias(GoogleCloudDiscoveryengineV1alphaAssistantContent::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaAssistantContent');
