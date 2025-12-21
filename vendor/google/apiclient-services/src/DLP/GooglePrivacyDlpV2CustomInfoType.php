<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CustomInfoType extends \Google\Collection
{
  
  public const EXCLUSION_TYPE_EXCLUSION_TYPE_UNSPECIFIED = 'EXCLUSION_TYPE_UNSPECIFIED';
  
  public const EXCLUSION_TYPE_EXCLUSION_TYPE_EXCLUDE = 'EXCLUSION_TYPE_EXCLUDE';
  
  public const LIKELIHOOD_LIKELIHOOD_UNSPECIFIED = 'LIKELIHOOD_UNSPECIFIED';
  
  public const LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  protected $collection_key = 'detectionRules';
  protected $detectionRulesType = GooglePrivacyDlpV2DetectionRule::class;
  protected $detectionRulesDataType = 'array';
  protected $dictionaryType = GooglePrivacyDlpV2Dictionary::class;
  protected $dictionaryDataType = '';
  
  public $exclusionType;
  protected $infoTypeType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypeDataType = '';
  
  public $likelihood;
  protected $regexType = GooglePrivacyDlpV2Regex::class;
  protected $regexDataType = '';
  protected $sensitivityScoreType = GooglePrivacyDlpV2SensitivityScore::class;
  protected $sensitivityScoreDataType = '';
  protected $storedTypeType = GooglePrivacyDlpV2StoredType::class;
  protected $storedTypeDataType = '';
  protected $surrogateTypeType = GooglePrivacyDlpV2SurrogateType::class;
  protected $surrogateTypeDataType = '';

  
  public function setDetectionRules($detectionRules)
  {
    $this->detectionRules = $detectionRules;
  }
  
  public function getDetectionRules()
  {
    return $this->detectionRules;
  }
  
  public function setDictionary(GooglePrivacyDlpV2Dictionary $dictionary)
  {
    $this->dictionary = $dictionary;
  }
  
  public function getDictionary()
  {
    return $this->dictionary;
  }
  
  public function setExclusionType($exclusionType)
  {
    $this->exclusionType = $exclusionType;
  }
  
  public function getExclusionType()
  {
    return $this->exclusionType;
  }
  
  public function setInfoType(GooglePrivacyDlpV2InfoType $infoType)
  {
    $this->infoType = $infoType;
  }
  
  public function getInfoType()
  {
    return $this->infoType;
  }
  
  public function setLikelihood($likelihood)
  {
    $this->likelihood = $likelihood;
  }
  
  public function getLikelihood()
  {
    return $this->likelihood;
  }
  
  public function setRegex(GooglePrivacyDlpV2Regex $regex)
  {
    $this->regex = $regex;
  }
  
  public function getRegex()
  {
    return $this->regex;
  }
  
  public function setSensitivityScore(GooglePrivacyDlpV2SensitivityScore $sensitivityScore)
  {
    $this->sensitivityScore = $sensitivityScore;
  }
  
  public function getSensitivityScore()
  {
    return $this->sensitivityScore;
  }
  
  public function setStoredType(GooglePrivacyDlpV2StoredType $storedType)
  {
    $this->storedType = $storedType;
  }
  
  public function getStoredType()
  {
    return $this->storedType;
  }
  
  public function setSurrogateType(GooglePrivacyDlpV2SurrogateType $surrogateType)
  {
    $this->surrogateType = $surrogateType;
  }
  
  public function getSurrogateType()
  {
    return $this->surrogateType;
  }
}


class_alias(GooglePrivacyDlpV2CustomInfoType::class, 'Google_Service_DLP_GooglePrivacyDlpV2CustomInfoType');
