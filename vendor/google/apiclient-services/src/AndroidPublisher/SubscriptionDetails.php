<?php


namespace Google\Service\AndroidPublisher;

class SubscriptionDetails extends \Google\Model
{
  
  public const OFFER_PHASE_OFFER_PHASE_UNSPECIFIED = 'OFFER_PHASE_UNSPECIFIED';
  
  public const OFFER_PHASE_BASE = 'BASE';
  
  public const OFFER_PHASE_INTRODUCTORY = 'INTRODUCTORY';
  
  public const OFFER_PHASE_FREE_TRIAL = 'FREE_TRIAL';
  
  public $basePlanId;
  
  public $offerId;
  
  public $offerPhase;
  protected $offerPhaseDetailsType = OfferPhaseDetails::class;
  protected $offerPhaseDetailsDataType = '';
  
  public $servicePeriodEndTime;
  
  public $servicePeriodStartTime;

  
  public function setBasePlanId($basePlanId)
  {
    $this->basePlanId = $basePlanId;
  }
  
  public function getBasePlanId()
  {
    return $this->basePlanId;
  }
  
  public function setOfferId($offerId)
  {
    $this->offerId = $offerId;
  }
  
  public function getOfferId()
  {
    return $this->offerId;
  }
  
  public function setOfferPhase($offerPhase)
  {
    $this->offerPhase = $offerPhase;
  }
  
  public function getOfferPhase()
  {
    return $this->offerPhase;
  }
  
  public function setOfferPhaseDetails(OfferPhaseDetails $offerPhaseDetails)
  {
    $this->offerPhaseDetails = $offerPhaseDetails;
  }
  
  public function getOfferPhaseDetails()
  {
    return $this->offerPhaseDetails;
  }
  
  public function setServicePeriodEndTime($servicePeriodEndTime)
  {
    $this->servicePeriodEndTime = $servicePeriodEndTime;
  }
  
  public function getServicePeriodEndTime()
  {
    return $this->servicePeriodEndTime;
  }
  
  public function setServicePeriodStartTime($servicePeriodStartTime)
  {
    $this->servicePeriodStartTime = $servicePeriodStartTime;
  }
  
  public function getServicePeriodStartTime()
  {
    return $this->servicePeriodStartTime;
  }
}


class_alias(SubscriptionDetails::class, 'Google_Service_AndroidPublisher_SubscriptionDetails');
