<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InspectConfig extends \Google\Collection
{
  
  public const MIN_LIKELIHOOD_LIKELIHOOD_UNSPECIFIED = 'LIKELIHOOD_UNSPECIFIED';
  
  public const MIN_LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const MIN_LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const MIN_LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const MIN_LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const MIN_LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  protected $collection_key = 'ruleSet';
  
  public $contentOptions;
  protected $customInfoTypesType = GooglePrivacyDlpV2CustomInfoType::class;
  protected $customInfoTypesDataType = 'array';
  
  public $excludeInfoTypes;
  
  public $includeQuote;
  protected $infoTypesType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypesDataType = 'array';
  protected $limitsType = GooglePrivacyDlpV2FindingLimits::class;
  protected $limitsDataType = '';
  
  public $minLikelihood;
  protected $minLikelihoodPerInfoTypeType = GooglePrivacyDlpV2InfoTypeLikelihood::class;
  protected $minLikelihoodPerInfoTypeDataType = 'array';
  protected $ruleSetType = GooglePrivacyDlpV2InspectionRuleSet::class;
  protected $ruleSetDataType = 'array';

  
  public function setContentOptions($contentOptions)
  {
    $this->contentOptions = $contentOptions;
  }
  
  public function getContentOptions()
  {
    return $this->contentOptions;
  }
  
  public function setCustomInfoTypes($customInfoTypes)
  {
    $this->customInfoTypes = $customInfoTypes;
  }
  
  public function getCustomInfoTypes()
  {
    return $this->customInfoTypes;
  }
  
  public function setExcludeInfoTypes($excludeInfoTypes)
  {
    $this->excludeInfoTypes = $excludeInfoTypes;
  }
  
  public function getExcludeInfoTypes()
  {
    return $this->excludeInfoTypes;
  }
  
  public function setIncludeQuote($includeQuote)
  {
    $this->includeQuote = $includeQuote;
  }
  
  public function getIncludeQuote()
  {
    return $this->includeQuote;
  }
  
  public function setInfoTypes($infoTypes)
  {
    $this->infoTypes = $infoTypes;
  }
  
  public function getInfoTypes()
  {
    return $this->infoTypes;
  }
  
  public function setLimits(GooglePrivacyDlpV2FindingLimits $limits)
  {
    $this->limits = $limits;
  }
  
  public function getLimits()
  {
    return $this->limits;
  }
  
  public function setMinLikelihood($minLikelihood)
  {
    $this->minLikelihood = $minLikelihood;
  }
  
  public function getMinLikelihood()
  {
    return $this->minLikelihood;
  }
  
  public function setMinLikelihoodPerInfoType($minLikelihoodPerInfoType)
  {
    $this->minLikelihoodPerInfoType = $minLikelihoodPerInfoType;
  }
  
  public function getMinLikelihoodPerInfoType()
  {
    return $this->minLikelihoodPerInfoType;
  }
  
  public function setRuleSet($ruleSet)
  {
    $this->ruleSet = $ruleSet;
  }
  
  public function getRuleSet()
  {
    return $this->ruleSet;
  }
}


class_alias(GooglePrivacyDlpV2InspectConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2InspectConfig');
