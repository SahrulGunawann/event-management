<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TransformationDescription extends \Google\Model
{
  
  public const TYPE_TRANSFORMATION_TYPE_UNSPECIFIED = 'TRANSFORMATION_TYPE_UNSPECIFIED';
  
  public const TYPE_RECORD_SUPPRESSION = 'RECORD_SUPPRESSION';
  
  public const TYPE_REPLACE_VALUE = 'REPLACE_VALUE';
  
  public const TYPE_REPLACE_DICTIONARY = 'REPLACE_DICTIONARY';
  
  public const TYPE_REDACT = 'REDACT';
  
  public const TYPE_CHARACTER_MASK = 'CHARACTER_MASK';
  
  public const TYPE_CRYPTO_REPLACE_FFX_FPE = 'CRYPTO_REPLACE_FFX_FPE';
  
  public const TYPE_FIXED_SIZE_BUCKETING = 'FIXED_SIZE_BUCKETING';
  
  public const TYPE_BUCKETING = 'BUCKETING';
  
  public const TYPE_REPLACE_WITH_INFO_TYPE = 'REPLACE_WITH_INFO_TYPE';
  
  public const TYPE_TIME_PART = 'TIME_PART';
  
  public const TYPE_CRYPTO_HASH = 'CRYPTO_HASH';
  
  public const TYPE_DATE_SHIFT = 'DATE_SHIFT';
  
  public const TYPE_CRYPTO_DETERMINISTIC_CONFIG = 'CRYPTO_DETERMINISTIC_CONFIG';
  
  public const TYPE_REDACT_IMAGE = 'REDACT_IMAGE';
  
  public $condition;
  
  public $description;
  protected $infoTypeType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypeDataType = '';
  
  public $type;

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setInfoType(GooglePrivacyDlpV2InfoType $infoType)
  {
    $this->infoType = $infoType;
  }
  
  public function getInfoType()
  {
    return $this->infoType;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GooglePrivacyDlpV2TransformationDescription::class, 'Google_Service_DLP_GooglePrivacyDlpV2TransformationDescription');
