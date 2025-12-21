<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleHomePayload extends \Google\Model
{
  
  public $attachedToGoogleStructure;
  
  public $googleStructureId;
  
  public $partnerStructureId;

  
  public function setAttachedToGoogleStructure($attachedToGoogleStructure)
  {
    $this->attachedToGoogleStructure = $attachedToGoogleStructure;
  }
  
  public function getAttachedToGoogleStructure()
  {
    return $this->attachedToGoogleStructure;
  }
  
  public function setGoogleStructureId($googleStructureId)
  {
    $this->googleStructureId = $googleStructureId;
  }
  
  public function getGoogleStructureId()
  {
    return $this->googleStructureId;
  }
  
  public function setPartnerStructureId($partnerStructureId)
  {
    $this->partnerStructureId = $partnerStructureId;
  }
  
  public function getPartnerStructureId()
  {
    return $this->partnerStructureId;
  }
}


class_alias(GoogleHomePayload::class, 'Google_Service_PaymentsResellerSubscription_GoogleHomePayload');
