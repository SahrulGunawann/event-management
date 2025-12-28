<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaRecrawlUrisResponseFailureInfoFailureReason extends \Google\Model
{
  
  public const CORPUS_TYPE_CORPUS_TYPE_UNSPECIFIED = 'CORPUS_TYPE_UNSPECIFIED';
  
  public const CORPUS_TYPE_DESKTOP = 'DESKTOP';
  
  public const CORPUS_TYPE_MOBILE = 'MOBILE';
  
  public $corpusType;
  
  public $errorMessage;

  
  public function setCorpusType($corpusType)
  {
    $this->corpusType = $corpusType;
  }
  
  public function getCorpusType()
  {
    return $this->corpusType;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaRecrawlUrisResponseFailureInfoFailureReason::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaRecrawlUrisResponseFailureInfoFailureReason');
