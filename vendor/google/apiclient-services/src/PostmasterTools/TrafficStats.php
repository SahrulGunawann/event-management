<?php


namespace Google\Service\PostmasterTools;

class TrafficStats extends \Google\Collection
{
  
  public const DOMAIN_REPUTATION_REPUTATION_CATEGORY_UNSPECIFIED = 'REPUTATION_CATEGORY_UNSPECIFIED';
  
  public const DOMAIN_REPUTATION_HIGH = 'HIGH';
  
  public const DOMAIN_REPUTATION_MEDIUM = 'MEDIUM';
  
  public const DOMAIN_REPUTATION_LOW = 'LOW';
  
  public const DOMAIN_REPUTATION_BAD = 'BAD';
  protected $collection_key = 'spammyFeedbackLoops';
  protected $deliveryErrorsType = DeliveryError::class;
  protected $deliveryErrorsDataType = 'array';
  
  public $dkimSuccessRatio;
  
  public $dmarcSuccessRatio;
  
  public $domainReputation;
  
  public $inboundEncryptionRatio;
  protected $ipReputationsType = IpReputation::class;
  protected $ipReputationsDataType = 'array';
  
  public $name;
  
  public $outboundEncryptionRatio;
  protected $spammyFeedbackLoopsType = FeedbackLoop::class;
  protected $spammyFeedbackLoopsDataType = 'array';
  
  public $spfSuccessRatio;
  
  public $userReportedSpamRatio;
  
  public $userReportedSpamRatioLowerBound;
  
  public $userReportedSpamRatioUpperBound;

  
  public function setDeliveryErrors($deliveryErrors)
  {
    $this->deliveryErrors = $deliveryErrors;
  }
  
  public function getDeliveryErrors()
  {
    return $this->deliveryErrors;
  }
  public function setDkimSuccessRatio($dkimSuccessRatio)
  {
    $this->dkimSuccessRatio = $dkimSuccessRatio;
  }
  public function getDkimSuccessRatio()
  {
    return $this->dkimSuccessRatio;
  }
  public function setDmarcSuccessRatio($dmarcSuccessRatio)
  {
    $this->dmarcSuccessRatio = $dmarcSuccessRatio;
  }
  public function getDmarcSuccessRatio()
  {
    return $this->dmarcSuccessRatio;
  }
  
  public function setDomainReputation($domainReputation)
  {
    $this->domainReputation = $domainReputation;
  }
  
  public function getDomainReputation()
  {
    return $this->domainReputation;
  }
  public function setInboundEncryptionRatio($inboundEncryptionRatio)
  {
    $this->inboundEncryptionRatio = $inboundEncryptionRatio;
  }
  public function getInboundEncryptionRatio()
  {
    return $this->inboundEncryptionRatio;
  }
  
  public function setIpReputations($ipReputations)
  {
    $this->ipReputations = $ipReputations;
  }
  
  public function getIpReputations()
  {
    return $this->ipReputations;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  public function setOutboundEncryptionRatio($outboundEncryptionRatio)
  {
    $this->outboundEncryptionRatio = $outboundEncryptionRatio;
  }
  public function getOutboundEncryptionRatio()
  {
    return $this->outboundEncryptionRatio;
  }
  
  public function setSpammyFeedbackLoops($spammyFeedbackLoops)
  {
    $this->spammyFeedbackLoops = $spammyFeedbackLoops;
  }
  
  public function getSpammyFeedbackLoops()
  {
    return $this->spammyFeedbackLoops;
  }
  public function setSpfSuccessRatio($spfSuccessRatio)
  {
    $this->spfSuccessRatio = $spfSuccessRatio;
  }
  public function getSpfSuccessRatio()
  {
    return $this->spfSuccessRatio;
  }
  public function setUserReportedSpamRatio($userReportedSpamRatio)
  {
    $this->userReportedSpamRatio = $userReportedSpamRatio;
  }
  public function getUserReportedSpamRatio()
  {
    return $this->userReportedSpamRatio;
  }
  public function setUserReportedSpamRatioLowerBound($userReportedSpamRatioLowerBound)
  {
    $this->userReportedSpamRatioLowerBound = $userReportedSpamRatioLowerBound;
  }
  public function getUserReportedSpamRatioLowerBound()
  {
    return $this->userReportedSpamRatioLowerBound;
  }
  public function setUserReportedSpamRatioUpperBound($userReportedSpamRatioUpperBound)
  {
    $this->userReportedSpamRatioUpperBound = $userReportedSpamRatioUpperBound;
  }
  public function getUserReportedSpamRatioUpperBound()
  {
    return $this->userReportedSpamRatioUpperBound;
  }
}


class_alias(TrafficStats::class, 'Google_Service_PostmasterTools_TrafficStats');
