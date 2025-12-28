<?php


namespace Google\Service\AndroidPublisher;

class ProrationPeriodDetails extends \Google\Model
{
  
  public const ORIGINAL_OFFER_PHASE_OFFER_PHASE_UNSPECIFIED = 'OFFER_PHASE_UNSPECIFIED';
  
  public const ORIGINAL_OFFER_PHASE_BASE = 'BASE';
  
  public const ORIGINAL_OFFER_PHASE_INTRODUCTORY = 'INTRODUCTORY';
  
  public const ORIGINAL_OFFER_PHASE_FREE_TRIAL = 'FREE_TRIAL';
  
  public $linkedOrderId;
  
  public $originalOfferPhase;

  
  public function setLinkedOrderId($linkedOrderId)
  {
    $this->linkedOrderId = $linkedOrderId;
  }
  
  public function getLinkedOrderId()
  {
    return $this->linkedOrderId;
  }
  
  public function setOriginalOfferPhase($originalOfferPhase)
  {
    $this->originalOfferPhase = $originalOfferPhase;
  }
  
  public function getOriginalOfferPhase()
  {
    return $this->originalOfferPhase;
  }
}


class_alias(ProrationPeriodDetails::class, 'Google_Service_AndroidPublisher_ProrationPeriodDetails');
