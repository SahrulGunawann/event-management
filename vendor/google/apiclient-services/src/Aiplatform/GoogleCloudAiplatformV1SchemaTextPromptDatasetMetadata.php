<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTextPromptDatasetMetadata extends \Google\Collection
{
  protected $collection_key = 'stopSequences';
  
  public $candidateCount;
  
  public $gcsUri;
  protected $groundingConfigType = GoogleCloudAiplatformV1SchemaPredictParamsGroundingConfig::class;
  protected $groundingConfigDataType = '';
  
  public $hasPromptVariable;
  
  public $logprobs;
  
  public $maxOutputTokens;
  
  public $note;
  protected $promptApiSchemaType = GoogleCloudAiplatformV1SchemaPromptApiSchema::class;
  protected $promptApiSchemaDataType = '';
  
  public $promptType;
  
  public $seedEnabled;
  
  public $seedValue;
  
  public $stopSequences;
  
  public $systemInstruction;
  
  public $systemInstructionGcsUri;
  
  public $temperature;
  
  public $text;
  
  public $topK;
  
  public $topP;

  
  public function setCandidateCount($candidateCount)
  {
    $this->candidateCount = $candidateCount;
  }
  
  public function getCandidateCount()
  {
    return $this->candidateCount;
  }
  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
  
  public function setGroundingConfig(GoogleCloudAiplatformV1SchemaPredictParamsGroundingConfig $groundingConfig)
  {
    $this->groundingConfig = $groundingConfig;
  }
  
  public function getGroundingConfig()
  {
    return $this->groundingConfig;
  }
  
  public function setHasPromptVariable($hasPromptVariable)
  {
    $this->hasPromptVariable = $hasPromptVariable;
  }
  
  public function getHasPromptVariable()
  {
    return $this->hasPromptVariable;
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
  
  public function setNote($note)
  {
    $this->note = $note;
  }
  
  public function getNote()
  {
    return $this->note;
  }
  
  public function setPromptApiSchema(GoogleCloudAiplatformV1SchemaPromptApiSchema $promptApiSchema)
  {
    $this->promptApiSchema = $promptApiSchema;
  }
  
  public function getPromptApiSchema()
  {
    return $this->promptApiSchema;
  }
  
  public function setPromptType($promptType)
  {
    $this->promptType = $promptType;
  }
  
  public function getPromptType()
  {
    return $this->promptType;
  }
  
  public function setSeedEnabled($seedEnabled)
  {
    $this->seedEnabled = $seedEnabled;
  }
  
  public function getSeedEnabled()
  {
    return $this->seedEnabled;
  }
  
  public function setSeedValue($seedValue)
  {
    $this->seedValue = $seedValue;
  }
  
  public function getSeedValue()
  {
    return $this->seedValue;
  }
  
  public function setStopSequences($stopSequences)
  {
    $this->stopSequences = $stopSequences;
  }
  
  public function getStopSequences()
  {
    return $this->stopSequences;
  }
  
  public function setSystemInstruction($systemInstruction)
  {
    $this->systemInstruction = $systemInstruction;
  }
  
  public function getSystemInstruction()
  {
    return $this->systemInstruction;
  }
  
  public function setSystemInstructionGcsUri($systemInstructionGcsUri)
  {
    $this->systemInstructionGcsUri = $systemInstructionGcsUri;
  }
  
  public function getSystemInstructionGcsUri()
  {
    return $this->systemInstructionGcsUri;
  }
  
  public function setTemperature($temperature)
  {
    $this->temperature = $temperature;
  }
  
  public function getTemperature()
  {
    return $this->temperature;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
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


class_alias(GoogleCloudAiplatformV1SchemaTextPromptDatasetMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTextPromptDatasetMetadata');
