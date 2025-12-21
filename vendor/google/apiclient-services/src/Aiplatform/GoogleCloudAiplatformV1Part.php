<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Part extends \Google\Model
{
  protected $codeExecutionResultType = GoogleCloudAiplatformV1CodeExecutionResult::class;
  protected $codeExecutionResultDataType = '';
  protected $executableCodeType = GoogleCloudAiplatformV1ExecutableCode::class;
  protected $executableCodeDataType = '';
  protected $fileDataType = GoogleCloudAiplatformV1FileData::class;
  protected $fileDataDataType = '';
  protected $functionCallType = GoogleCloudAiplatformV1FunctionCall::class;
  protected $functionCallDataType = '';
  protected $functionResponseType = GoogleCloudAiplatformV1FunctionResponse::class;
  protected $functionResponseDataType = '';
  protected $inlineDataType = GoogleCloudAiplatformV1Blob::class;
  protected $inlineDataDataType = '';
  protected $mediaResolutionType = GoogleCloudAiplatformV1PartMediaResolution::class;
  protected $mediaResolutionDataType = '';
  
  public $text;
  
  public $thought;
  
  public $thoughtSignature;
  protected $videoMetadataType = GoogleCloudAiplatformV1VideoMetadata::class;
  protected $videoMetadataDataType = '';

  
  public function setCodeExecutionResult(GoogleCloudAiplatformV1CodeExecutionResult $codeExecutionResult)
  {
    $this->codeExecutionResult = $codeExecutionResult;
  }
  
  public function getCodeExecutionResult()
  {
    return $this->codeExecutionResult;
  }
  
  public function setExecutableCode(GoogleCloudAiplatformV1ExecutableCode $executableCode)
  {
    $this->executableCode = $executableCode;
  }
  
  public function getExecutableCode()
  {
    return $this->executableCode;
  }
  
  public function setFileData(GoogleCloudAiplatformV1FileData $fileData)
  {
    $this->fileData = $fileData;
  }
  
  public function getFileData()
  {
    return $this->fileData;
  }
  
  public function setFunctionCall(GoogleCloudAiplatformV1FunctionCall $functionCall)
  {
    $this->functionCall = $functionCall;
  }
  
  public function getFunctionCall()
  {
    return $this->functionCall;
  }
  
  public function setFunctionResponse(GoogleCloudAiplatformV1FunctionResponse $functionResponse)
  {
    $this->functionResponse = $functionResponse;
  }
  
  public function getFunctionResponse()
  {
    return $this->functionResponse;
  }
  
  public function setInlineData(GoogleCloudAiplatformV1Blob $inlineData)
  {
    $this->inlineData = $inlineData;
  }
  
  public function getInlineData()
  {
    return $this->inlineData;
  }
  
  public function setMediaResolution(GoogleCloudAiplatformV1PartMediaResolution $mediaResolution)
  {
    $this->mediaResolution = $mediaResolution;
  }
  
  public function getMediaResolution()
  {
    return $this->mediaResolution;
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
  
  public function setThoughtSignature($thoughtSignature)
  {
    $this->thoughtSignature = $thoughtSignature;
  }
  
  public function getThoughtSignature()
  {
    return $this->thoughtSignature;
  }
  
  public function setVideoMetadata(GoogleCloudAiplatformV1VideoMetadata $videoMetadata)
  {
    $this->videoMetadata = $videoMetadata;
  }
  
  public function getVideoMetadata()
  {
    return $this->videoMetadata;
  }
}


class_alias(GoogleCloudAiplatformV1Part::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Part');
