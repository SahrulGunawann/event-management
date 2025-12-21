<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerationConfig extends \Google\Collection
{
  
  public const MEDIA_RESOLUTION_MEDIA_RESOLUTION_UNSPECIFIED = 'MEDIA_RESOLUTION_UNSPECIFIED';
  
  public const MEDIA_RESOLUTION_MEDIA_RESOLUTION_LOW = 'MEDIA_RESOLUTION_LOW';
  
  public const MEDIA_RESOLUTION_MEDIA_RESOLUTION_MEDIUM = 'MEDIA_RESOLUTION_MEDIUM';
  
  public const MEDIA_RESOLUTION_MEDIA_RESOLUTION_HIGH = 'MEDIA_RESOLUTION_HIGH';
  protected $collection_key = 'stopSequences';
  
  public $audioTimestamp;
  
  public $candidateCount;
  
  public $enableAffectiveDialog;
  
  public $frequencyPenalty;
  protected $imageConfigType = GoogleCloudAiplatformV1ImageConfig::class;
  protected $imageConfigDataType = '';
  
  public $logprobs;
  
  public $maxOutputTokens;
  
  public $mediaResolution;
  
  public $presencePenalty;
  
  public $responseJsonSchema;
  
  public $responseLogprobs;
  
  public $responseMimeType;
  
  public $responseModalities;
  protected $responseSchemaType = GoogleCloudAiplatformV1Schema::class;
  protected $responseSchemaDataType = '';
  protected $routingConfigType = GoogleCloudAiplatformV1GenerationConfigRoutingConfig::class;
  protected $routingConfigDataType = '';
  
  public $seed;
  protected $speechConfigType = GoogleCloudAiplatformV1SpeechConfig::class;
  protected $speechConfigDataType = '';
  
  public $stopSequences;
  
  public $temperature;
  protected $thinkingConfigType = GoogleCloudAiplatformV1GenerationConfigThinkingConfig::class;
  protected $thinkingConfigDataType = '';
  
  public $topK;
  
  public $topP;

  
  public function setAudioTimestamp($audioTimestamp)
  {
    $this->audioTimestamp = $audioTimestamp;
  }
  
  public function getAudioTimestamp()
  {
    return $this->audioTimestamp;
  }
  
  public function setCandidateCount($candidateCount)
  {
    $this->candidateCount = $candidateCount;
  }
  
  public function getCandidateCount()
  {
    return $this->candidateCount;
  }
  
  public function setEnableAffectiveDialog($enableAffectiveDialog)
  {
    $this->enableAffectiveDialog = $enableAffectiveDialog;
  }
  
  public function getEnableAffectiveDialog()
  {
    return $this->enableAffectiveDialog;
  }
  
  public function setFrequencyPenalty($frequencyPenalty)
  {
    $this->frequencyPenalty = $frequencyPenalty;
  }
  
  public function getFrequencyPenalty()
  {
    return $this->frequencyPenalty;
  }
  
  public function setImageConfig(GoogleCloudAiplatformV1ImageConfig $imageConfig)
  {
    $this->imageConfig = $imageConfig;
  }
  
  public function getImageConfig()
  {
    return $this->imageConfig;
  }
  
  public function setLogprobs($logprobs)
  {
    $this->logprobs = $logprobs;
  }
  
  public function getLogprobs()
  {
    return $this->logprobs;
  }
  
  public function setMaxOutputTokens($maxOutputTokens)
  {
    $this->maxOutputTokens = $maxOutputTokens;
  }
  
  public function getMaxOutputTokens()
  {
    return $this->maxOutputTokens;
  }
  
  public function setMediaResolution($mediaResolution)
  {
    $this->mediaResolution = $mediaResolution;
  }
  
  public function getMediaResolution()
  {
    return $this->mediaResolution;
  }
  
  public function setPresencePenalty($presencePenalty)
  {
    $this->presencePenalty = $presencePenalty;
  }
  
  public function getPresencePenalty()
  {
    return $this->presencePenalty;
  }
  
  public function setResponseJsonSchema($responseJsonSchema)
  {
    $this->responseJsonSchema = $responseJsonSchema;
  }
  
  public function getResponseJsonSchema()
  {
    return $this->responseJsonSchema;
  }
  
  public function setResponseLogprobs($responseLogprobs)
  {
    $this->responseLogprobs = $responseLogprobs;
  }
  
  public function getResponseLogprobs()
  {
    return $this->responseLogprobs;
  }
  
  public function setResponseMimeType($responseMimeType)
  {
    $this->responseMimeType = $responseMimeType;
  }
  
  public function getResponseMimeType()
  {
    return $this->responseMimeType;
  }
  
  public function setResponseModalities($responseModalities)
  {
    $this->responseModalities = $responseModalities;
  }
  
  public function getResponseModalities()
  {
    return $this->responseModalities;
  }
  
  public function setResponseSchema(GoogleCloudAiplatformV1Schema $responseSchema)
  {
    $this->responseSchema = $responseSchema;
  }
  
  public function getResponseSchema()
  {
    return $this->responseSchema;
  }
  
  public function setRoutingConfig(GoogleCloudAiplatformV1GenerationConfigRoutingConfig $routingConfig)
  {
    $this->routingConfig = $routingConfig;
  }
  
  public function getRoutingConfig()
  {
    return $this->routingConfig;
  }
  
  public function setSeed($seed)
  {
    $this->seed = $seed;
  }
  
  public function getSeed()
  {
    return $this->seed;
  }
  
  public function setSpeechConfig(GoogleCloudAiplatformV1SpeechConfig $speechConfig)
  {
    $this->speechConfig = $speechConfig;
  }
  
  public function getSpeechConfig()
  {
    return $this->speechConfig;
  }
  
  public function setStopSequences($stopSequences)
  {
    $this->stopSequences = $stopSequences;
  }
  
  public function getStopSequences()
  {
    return $this->stopSequences;
  }
  
  public function setTemperature($temperature)
  {
    $this->temperature = $temperature;
  }
  
  public function getTemperature()
  {
    return $this->temperature;
  }
  
  public function setThinkingConfig(GoogleCloudAiplatformV1GenerationConfigThinkingConfig $thinkingConfig)
  {
    $this->thinkingConfig = $thinkingConfig;
  }
  
  public function getThinkingConfig()
  {
    return $this->thinkingConfig;
  }
  
  public function setTopK($topK)
  {
    $this->topK = $topK;
  }
  
  public function getTopK()
  {
    return $this->topK;
  }
  
  public function setTopP($topP)
  {
    $this->topP = $topP;
  }
  
  public function getTopP()
  {
    return $this->topP;
  }
}


class_alias(GoogleCloudAiplatformV1GenerationConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerationConfig');
