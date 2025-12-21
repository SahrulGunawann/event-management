<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Candidate extends \Google\Collection
{
  
  public const FINISH_REASON_FINISH_REASON_UNSPECIFIED = 'FINISH_REASON_UNSPECIFIED';
  
  public const FINISH_REASON_STOP = 'STOP';
  
  public const FINISH_REASON_MAX_TOKENS = 'MAX_TOKENS';
  
  public const FINISH_REASON_SAFETY = 'SAFETY';
  
  public const FINISH_REASON_RECITATION = 'RECITATION';
  
  public const FINISH_REASON_OTHER = 'OTHER';
  
  public const FINISH_REASON_BLOCKLIST = 'BLOCKLIST';
  
  public const FINISH_REASON_PROHIBITED_CONTENT = 'PROHIBITED_CONTENT';
  
  public const FINISH_REASON_SPII = 'SPII';
  
  public const FINISH_REASON_MALFORMED_FUNCTION_CALL = 'MALFORMED_FUNCTION_CALL';
  
  public const FINISH_REASON_MODEL_ARMOR = 'MODEL_ARMOR';
  
  public const FINISH_REASON_IMAGE_SAFETY = 'IMAGE_SAFETY';
  
  public const FINISH_REASON_IMAGE_PROHIBITED_CONTENT = 'IMAGE_PROHIBITED_CONTENT';
  
  public const FINISH_REASON_IMAGE_RECITATION = 'IMAGE_RECITATION';
  
  public const FINISH_REASON_IMAGE_OTHER = 'IMAGE_OTHER';
  
  public const FINISH_REASON_UNEXPECTED_TOOL_CALL = 'UNEXPECTED_TOOL_CALL';
  
  public const FINISH_REASON_NO_IMAGE = 'NO_IMAGE';
  protected $collection_key = 'safetyRatings';
  
  public $avgLogprobs;
  protected $citationMetadataType = GoogleCloudAiplatformV1CitationMetadata::class;
  protected $citationMetadataDataType = '';
  protected $contentType = GoogleCloudAiplatformV1Content::class;
  protected $contentDataType = '';
  
  public $finishMessage;
  
  public $finishReason;
  protected $groundingMetadataType = GoogleCloudAiplatformV1GroundingMetadata::class;
  protected $groundingMetadataDataType = '';
  
  public $index;
  protected $logprobsResultType = GoogleCloudAiplatformV1LogprobsResult::class;
  protected $logprobsResultDataType = '';
  protected $safetyRatingsType = GoogleCloudAiplatformV1SafetyRating::class;
  protected $safetyRatingsDataType = 'array';
  protected $urlContextMetadataType = GoogleCloudAiplatformV1UrlContextMetadata::class;
  protected $urlContextMetadataDataType = '';

  public function setAvgLogprobs($avgLogprobs)
  {
    $this->avgLogprobs = $avgLogprobs;
  }
  public function getAvgLogprobs()
  {
    return $this->avgLogprobs;
  }
  
  public function setCitationMetadata(GoogleCloudAiplatformV1CitationMetadata $citationMetadata)
  {
    $this->citationMetadata = $citationMetadata;
  }
  
  public function getCitationMetadata()
  {
    return $this->citationMetadata;
  }
  
  public function setContent(GoogleCloudAiplatformV1Content $content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setFinishMessage($finishMessage)
  {
    $this->finishMessage = $finishMessage;
  }
  
  public function getFinishMessage()
  {
    return $this->finishMessage;
  }
  
  public function setFinishReason($finishReason)
  {
    $this->finishReason = $finishReason;
  }
  
  public function getFinishReason()
  {
    return $this->finishReason;
  }
  
  public function setGroundingMetadata(GoogleCloudAiplatformV1GroundingMetadata $groundingMetadata)
  {
    $this->groundingMetadata = $groundingMetadata;
  }
  
  public function getGroundingMetadata()
  {
    return $this->groundingMetadata;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setLogprobsResult(GoogleCloudAiplatformV1LogprobsResult $logprobsResult)
  {
    $this->logprobsResult = $logprobsResult;
  }
  
  public function getLogprobsResult()
  {
    return $this->logprobsResult;
  }
  
  public function setSafetyRatings($safetyRatings)
  {
    $this->safetyRatings = $safetyRatings;
  }
  
  public function getSafetyRatings()
  {
    return $this->safetyRatings;
  }
  
  public function setUrlContextMetadata(GoogleCloudAiplatformV1UrlContextMetadata $urlContextMetadata)
  {
    $this->urlContextMetadata = $urlContextMetadata;
  }
  
  public function getUrlContextMetadata()
  {
    return $this->urlContextMetadata;
  }
}


class_alias(GoogleCloudAiplatformV1Candidate::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Candidate');
