<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerateContentResponse extends \Google\Collection
{
  protected $collection_key = 'candidates';
  protected $candidatesType = GoogleCloudAiplatformV1Candidate::class;
  protected $candidatesDataType = 'array';
  
  public $createTime;
  
  public $modelVersion;
  protected $promptFeedbackType = GoogleCloudAiplatformV1GenerateContentResponsePromptFeedback::class;
  protected $promptFeedbackDataType = '';
  
  public $responseId;
  protected $usageMetadataType = GoogleCloudAiplatformV1GenerateContentResponseUsageMetadata::class;
  protected $usageMetadataDataType = '';

  
  public function setCandidates($candidates)
  {
    $this->candidates = $candidates;
  }
  
  public function getCandidates()
  {
    return $this->candidates;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setModelVersion($modelVersion)
  {
    $this->modelVersion = $modelVersion;
  }
  
  public function getModelVersion()
  {
    return $this->modelVersion;
  }
  
  public function setPromptFeedback(GoogleCloudAiplatformV1GenerateContentResponsePromptFeedback $promptFeedback)
  {
    $this->promptFeedback = $promptFeedback;
  }
  
  public function getPromptFeedback()
  {
    return $this->promptFeedback;
  }
  
  public function setResponseId($responseId)
  {
    $this->responseId = $responseId;
  }
  
  public function getResponseId()
  {
    return $this->responseId;
  }
  
  public function setUsageMetadata(GoogleCloudAiplatformV1GenerateContentResponseUsageMetadata $usageMetadata)
  {
    $this->usageMetadata = $usageMetadata;
  }
  
  public function getUsageMetadata()
  {
    return $this->usageMetadata;
  }
}


class_alias(GoogleCloudAiplatformV1GenerateContentResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerateContentResponse');
