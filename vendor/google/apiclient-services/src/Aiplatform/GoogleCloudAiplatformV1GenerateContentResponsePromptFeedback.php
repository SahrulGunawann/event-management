<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerateContentResponsePromptFeedback extends \Google\Collection
{
  
  public const BLOCK_REASON_BLOCKED_REASON_UNSPECIFIED = 'BLOCKED_REASON_UNSPECIFIED';
  
  public const BLOCK_REASON_SAFETY = 'SAFETY';
  
  public const BLOCK_REASON_OTHER = 'OTHER';
  
  public const BLOCK_REASON_BLOCKLIST = 'BLOCKLIST';
  
  public const BLOCK_REASON_PROHIBITED_CONTENT = 'PROHIBITED_CONTENT';
  
  public const BLOCK_REASON_MODEL_ARMOR = 'MODEL_ARMOR';
  
  public const BLOCK_REASON_IMAGE_SAFETY = 'IMAGE_SAFETY';
  
  public const BLOCK_REASON_JAILBREAK = 'JAILBREAK';
  protected $collection_key = 'safetyRatings';
  
  public $blockReason;
  
  public $blockReasonMessage;
  protected $safetyRatingsType = GoogleCloudAiplatformV1SafetyRating::class;
  protected $safetyRatingsDataType = 'array';

  
  public function setBlockReason($blockReason)
  {
    $this->blockReason = $blockReason;
  }
  
  public function getBlockReason()
  {
    return $this->blockReason;
  }
  
  public function setBlockReasonMessage($blockReasonMessage)
  {
    $this->blockReasonMessage = $blockReasonMessage;
  }
  
  public function getBlockReasonMessage()
  {
    return $this->blockReasonMessage;
  }
  
  public function setSafetyRatings($safetyRatings)
  {
    $this->safetyRatings = $safetyRatings;
  }
  
  public function getSafetyRatings()
  {
    return $this->safetyRatings;
  }
}


class_alias(GoogleCloudAiplatformV1GenerateContentResponsePromptFeedback::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerateContentResponsePromptFeedback');
