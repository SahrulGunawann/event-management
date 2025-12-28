<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EnterpriseWebSearch extends \Google\Collection
{
  
  public const BLOCKING_CONFIDENCE_PHISH_BLOCK_THRESHOLD_UNSPECIFIED = 'PHISH_BLOCK_THRESHOLD_UNSPECIFIED';
  
  public const BLOCKING_CONFIDENCE_BLOCK_LOW_AND_ABOVE = 'BLOCK_LOW_AND_ABOVE';
  
  public const BLOCKING_CONFIDENCE_BLOCK_MEDIUM_AND_ABOVE = 'BLOCK_MEDIUM_AND_ABOVE';
  
  public const BLOCKING_CONFIDENCE_BLOCK_HIGH_AND_ABOVE = 'BLOCK_HIGH_AND_ABOVE';
  
  public const BLOCKING_CONFIDENCE_BLOCK_HIGHER_AND_ABOVE = 'BLOCK_HIGHER_AND_ABOVE';
  
  public const BLOCKING_CONFIDENCE_BLOCK_VERY_HIGH_AND_ABOVE = 'BLOCK_VERY_HIGH_AND_ABOVE';
  
  public const BLOCKING_CONFIDENCE_BLOCK_ONLY_EXTREMELY_HIGH = 'BLOCK_ONLY_EXTREMELY_HIGH';
  protected $collection_key = 'excludeDomains';
  
  public $blockingConfidence;
  
  public $excludeDomains;

  
  public function setBlockingConfidence($blockingConfidence)
  {
    $this->blockingConfidence = $blockingConfidence;
  }
  
  public function getBlockingConfidence()
  {
    return $this->blockingConfidence;
  }
  
  public function setExcludeDomains($excludeDomains)
  {
    $this->excludeDomains = $excludeDomains;
  }
  
  public function getExcludeDomains()
  {
    return $this->excludeDomains;
  }
}


class_alias(GoogleCloudAiplatformV1EnterpriseWebSearch::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EnterpriseWebSearch');
