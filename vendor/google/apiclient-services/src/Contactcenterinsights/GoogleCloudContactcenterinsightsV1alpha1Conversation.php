<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1Conversation extends \Google\Collection
{
  
  public const MEDIUM_MEDIUM_UNSPECIFIED = 'MEDIUM_UNSPECIFIED';
  
  public const MEDIUM_PHONE_CALL = 'PHONE_CALL';
  
  public const MEDIUM_CHAT = 'CHAT';
  protected $collection_key = 'runtimeAnnotations';
  
  public $agentId;
  protected $callMetadataType = GoogleCloudContactcenterinsightsV1alpha1ConversationCallMetadata::class;
  protected $callMetadataDataType = '';
  
  public $createTime;
  protected $dataSourceType = GoogleCloudContactcenterinsightsV1alpha1ConversationDataSource::class;
  protected $dataSourceDataType = '';
  protected $dialogflowIntentsType = GoogleCloudContactcenterinsightsV1alpha1DialogflowIntent::class;
  protected $dialogflowIntentsDataType = 'map';
  
  public $duration;
  
  public $expireTime;
  
  public $labels;
  
  public $languageCode;
  protected $latestAnalysisType = GoogleCloudContactcenterinsightsV1alpha1Analysis::class;
  protected $latestAnalysisDataType = '';
  protected $latestSummaryType = GoogleCloudContactcenterinsightsV1alpha1ConversationSummarizationSuggestionData::class;
  protected $latestSummaryDataType = '';
  
  public $medium;
  
  public $metadataJson;
  
  public $name;
  
  public $obfuscatedUserId;
  protected $qualityMetadataType = GoogleCloudContactcenterinsightsV1alpha1ConversationQualityMetadata::class;
  protected $qualityMetadataDataType = '';
  protected $runtimeAnnotationsType = GoogleCloudContactcenterinsightsV1alpha1RuntimeAnnotation::class;
  protected $runtimeAnnotationsDataType = 'array';
  
  public $startTime;
  protected $transcriptType = GoogleCloudContactcenterinsightsV1alpha1ConversationTranscript::class;
  protected $transcriptDataType = '';
  
  public $ttl;
  
  public $turnCount;
  
  public $updateTime;

  
  public function setAgentId($agentId)
  {
    $this->agentId = $agentId;
  }
  
  public function getAgentId()
  {
    return $this->agentId;
  }
  
  public function setCallMetadata(GoogleCloudContactcenterinsightsV1alpha1ConversationCallMetadata $callMetadata)
  {
    $this->callMetadata = $callMetadata;
  }
  
  public function getCallMetadata()
  {
    return $this->callMetadata;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataSource(GoogleCloudContactcenterinsightsV1alpha1ConversationDataSource $dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setDialogflowIntents($dialogflowIntents)
  {
    $this->dialogflowIntents = $dialogflowIntents;
  }
  
  public function getDialogflowIntents()
  {
    return $this->dialogflowIntents;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLatestAnalysis(GoogleCloudContactcenterinsightsV1alpha1Analysis $latestAnalysis)
  {
    $this->latestAnalysis = $latestAnalysis;
  }
  
  public function getLatestAnalysis()
  {
    return $this->latestAnalysis;
  }
  
  public function setLatestSummary(GoogleCloudContactcenterinsightsV1alpha1ConversationSummarizationSuggestionData $latestSummary)
  {
    $this->latestSummary = $latestSummary;
  }
  
  public function getLatestSummary()
  {
    return $this->latestSummary;
  }
  
  public function setMedium($medium)
  {
    $this->medium = $medium;
  }
  
  public function getMedium()
  {
    return $this->medium;
  }
  
  public function setMetadataJson($metadataJson)
  {
    $this->metadataJson = $metadataJson;
  }
  
  public function getMetadataJson()
  {
    return $this->metadataJson;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObfuscatedUserId($obfuscatedUserId)
  {
    $this->obfuscatedUserId = $obfuscatedUserId;
  }
  
  public function getObfuscatedUserId()
  {
    return $this->obfuscatedUserId;
  }
  
  public function setQualityMetadata(GoogleCloudContactcenterinsightsV1alpha1ConversationQualityMetadata $qualityMetadata)
  {
    $this->qualityMetadata = $qualityMetadata;
  }
  
  public function getQualityMetadata()
  {
    return $this->qualityMetadata;
  }
  
  public function setRuntimeAnnotations($runtimeAnnotations)
  {
    $this->runtimeAnnotations = $runtimeAnnotations;
  }
  
  public function getRuntimeAnnotations()
  {
    return $this->runtimeAnnotations;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTranscript(GoogleCloudContactcenterinsightsV1alpha1ConversationTranscript $transcript)
  {
    $this->transcript = $transcript;
  }
  
  public function getTranscript()
  {
    return $this->transcript;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
  
  public function setTurnCount($turnCount)
  {
    $this->turnCount = $turnCount;
  }
  
  public function getTurnCount()
  {
    return $this->turnCount;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1Conversation::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1Conversation');
