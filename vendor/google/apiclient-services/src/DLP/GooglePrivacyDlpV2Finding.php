<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Finding extends \Google\Model
{
  
  public const LIKELIHOOD_LIKELIHOOD_UNSPECIFIED = 'LIKELIHOOD_UNSPECIFIED';
  
  public const LIKELIHOOD_VERY_UNLIKELY = 'VERY_UNLIKELY';
  
  public const LIKELIHOOD_UNLIKELY = 'UNLIKELY';
  
  public const LIKELIHOOD_POSSIBLE = 'POSSIBLE';
  
  public const LIKELIHOOD_LIKELY = 'LIKELY';
  
  public const LIKELIHOOD_VERY_LIKELY = 'VERY_LIKELY';
  
  public $createTime;
  
  public $findingId;
  protected $infoTypeType = GooglePrivacyDlpV2InfoType::class;
  protected $infoTypeDataType = '';
  
  public $jobCreateTime;
  
  public $jobName;
  
  public $labels;
  
  public $likelihood;
  protected $locationType = GooglePrivacyDlpV2Location::class;
  protected $locationDataType = '';
  
  public $name;
  
  public $quote;
  protected $quoteInfoType = GooglePrivacyDlpV2QuoteInfo::class;
  protected $quoteInfoDataType = '';
  
  public $resourceName;
  
  public $triggerName;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFindingId($findingId)
  {
    $this->findingId = $findingId;
  }
  
  public function getFindingId()
  {
    return $this->findingId;
  }
  
  public function setInfoType(GooglePrivacyDlpV2InfoType $infoType)
  {
    $this->infoType = $infoType;
  }
  
  public function getInfoType()
  {
    return $this->infoType;
  }
  
  public function setJobCreateTime($jobCreateTime)
  {
    $this->jobCreateTime = $jobCreateTime;
  }
  
  public function getJobCreateTime()
  {
    return $this->jobCreateTime;
  }
  
  public function setJobName($jobName)
  {
    $this->jobName = $jobName;
  }
  
  public function getJobName()
  {
    return $this->jobName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLikelihood($likelihood)
  {
    $this->likelihood = $likelihood;
  }
  
  public function getLikelihood()
  {
    return $this->likelihood;
  }
  
  public function setLocation(GooglePrivacyDlpV2Location $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQuote($quote)
  {
    $this->quote = $quote;
  }
  
  public function getQuote()
  {
    return $this->quote;
  }
  
  public function setQuoteInfo(GooglePrivacyDlpV2QuoteInfo $quoteInfo)
  {
    $this->quoteInfo = $quoteInfo;
  }
  
  public function getQuoteInfo()
  {
    return $this->quoteInfo;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setTriggerName($triggerName)
  {
    $this->triggerName = $triggerName;
  }
  
  public function getTriggerName()
  {
    return $this->triggerName;
  }
}


class_alias(GooglePrivacyDlpV2Finding::class, 'Google_Service_DLP_GooglePrivacyDlpV2Finding');
