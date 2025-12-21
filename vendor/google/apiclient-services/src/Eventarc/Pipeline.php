<?php


namespace Google\Service\Eventarc;

class Pipeline extends \Google\Collection
{
  protected $collection_key = 'mediations';
  
  public $annotations;
  
  public $createTime;
  
  public $cryptoKeyName;
  protected $destinationsType = GoogleCloudEventarcV1PipelineDestination::class;
  protected $destinationsDataType = 'array';
  
  public $displayName;
  
  public $etag;
  protected $inputPayloadFormatType = GoogleCloudEventarcV1PipelineMessagePayloadFormat::class;
  protected $inputPayloadFormatDataType = '';
  
  public $labels;
  protected $loggingConfigType = LoggingConfig::class;
  protected $loggingConfigDataType = '';
  protected $mediationsType = GoogleCloudEventarcV1PipelineMediation::class;
  protected $mediationsDataType = 'array';
  
  public $name;
  protected $retryPolicyType = GoogleCloudEventarcV1PipelineRetryPolicy::class;
  protected $retryPolicyDataType = '';
  
  public $satisfiesPzs;
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCryptoKeyName($cryptoKeyName)
  {
    $this->cryptoKeyName = $cryptoKeyName;
  }
  
  public function getCryptoKeyName()
  {
    return $this->cryptoKeyName;
  }
  
  public function setDestinations($destinations)
  {
    $this->destinations = $destinations;
  }
  
  public function getDestinations()
  {
    return $this->destinations;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setInputPayloadFormat(GoogleCloudEventarcV1PipelineMessagePayloadFormat $inputPayloadFormat)
  {
    $this->inputPayloadFormat = $inputPayloadFormat;
  }
  
  public function getInputPayloadFormat()
  {
    return $this->inputPayloadFormat;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLoggingConfig(LoggingConfig $loggingConfig)
  {
    $this->loggingConfig = $loggingConfig;
  }
  
  public function getLoggingConfig()
  {
    return $this->loggingConfig;
  }
  
  public function setMediations($mediations)
  {
    $this->mediations = $mediations;
  }
  
  public function getMediations()
  {
    return $this->mediations;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRetryPolicy(GoogleCloudEventarcV1PipelineRetryPolicy $retryPolicy)
  {
    $this->retryPolicy = $retryPolicy;
  }
  
  public function getRetryPolicy()
  {
    return $this->retryPolicy;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(Pipeline::class, 'Google_Service_Eventarc_Pipeline');
