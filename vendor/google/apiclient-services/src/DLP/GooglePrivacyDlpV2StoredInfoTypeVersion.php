<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2StoredInfoTypeVersion extends \Google\Collection
{
  
  public const STATE_STORED_INFO_TYPE_STATE_UNSPECIFIED = 'STORED_INFO_TYPE_STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_INVALID = 'INVALID';
  protected $collection_key = 'errors';
  protected $configType = GooglePrivacyDlpV2StoredInfoTypeConfig::class;
  protected $configDataType = '';
  
  public $createTime;
  protected $errorsType = GooglePrivacyDlpV2Error::class;
  protected $errorsDataType = 'array';
  
  public $state;
  protected $statsType = GooglePrivacyDlpV2StoredInfoTypeStats::class;
  protected $statsDataType = '';

  
  public function setConfig(GooglePrivacyDlpV2StoredInfoTypeConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStats(GooglePrivacyDlpV2StoredInfoTypeStats $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
}


class_alias(GooglePrivacyDlpV2StoredInfoTypeVersion::class, 'Google_Service_DLP_GooglePrivacyDlpV2StoredInfoTypeVersion');
